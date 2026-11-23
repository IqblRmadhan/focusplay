<?php

namespace Tests\Feature;

use App\Models\AiCreditTransaction;
use App\Models\User;
use App\Services\AiCreditService;
use DomainException;
use Illuminate\Foundation\Testing\RefreshDatabase;
use InvalidArgumentException;
use LogicException;
use RuntimeException;
use Tests\TestCase;

class AiCreditServiceTest extends TestCase
{
    use RefreshDatabase;

    public function test_new_accounts_start_at_zero_without_a_credit_transaction(): void
    {
        $user = $this->createParent('parent');
        $credits = app(AiCreditService::class);

        $this->assertSame(0, $credits->balance($user));
        $this->assertFalse($credits->hasEnoughCredits($user));
        $this->assertDatabaseCount('ai_credit_wallets', 0);

        $wallet = $credits->ensureWallet($user);

        $this->assertSame(0, $wallet->balance);
        $this->assertSame($wallet->id, $credits->ensureWallet($user)->id);
        $this->assertDatabaseCount('ai_credit_wallets', 1);
        $this->assertDatabaseCount('ai_credit_transactions', 0);
    }

    public function test_balances_are_isolated_and_only_the_signed_in_accounts_balance_is_shown(): void
    {
        $parent = $this->createParent('parent');
        $other = $this->createParent('other');
        $credits = app(AiCreditService::class);
        $credits->addCredits($parent, 7, 'test:isolated', 'Testing account isolation');

        $this->assertSame(0, $credits->balance($other));
        $this->assertTrue($credits->hasEnoughCredits($parent));

        $this->actingAs($other)->get(route('premium.index', ['user_id' => $parent->id, 'balance' => 99]))
            ->assertOk()->assertSeeText('0 kredit')->assertDontSeeText('7 kredit');
        $this->get(route('dashboard'))->assertOk()->assertSeeText('0 kredit');

        $this->actingAs($parent)->get(route('premium.index'))->assertOk()->assertSeeText('7 kredit');
        $this->get(route('dashboard'))->assertOk()->assertSeeText('7 kredit');
        $this->assertSame(7, $credits->balance($parent));
    }

    public function test_credit_and_debit_keep_the_balance_and_transaction_history_consistent(): void
    {
        $user = $this->createParent('parent');
        $credits = app(AiCreditService::class);

        $credit = $credits->addCredits($user, 5, 'test:add', 'Credit test');
        $debit = $credits->useCredits($user, 1, 'test:use', 'Analysis test');

        $this->assertSame(4, $credits->balance($user->fresh()));
        $this->assertSame($credit->wallet->id, $debit->wallet->id);
        $this->assertDatabaseHas('ai_credit_transactions', [
            'id' => $credit->id, 'type' => 'credit', 'amount' => 5, 'balance_before' => 0,
            'balance_after' => 5, 'reference' => 'test:add', 'description' => 'Credit test',
        ]);
        $this->assertDatabaseHas('ai_credit_transactions', [
            'id' => $debit->id, 'type' => 'debit', 'amount' => 1, 'balance_before' => 5,
            'balance_after' => 4, 'reference' => 'test:use', 'description' => 'Analysis test',
        ]);
        $this->assertNotNull($debit->created_at);
    }

    public function test_insufficient_or_invalid_amounts_do_not_change_balance_or_history(): void
    {
        $user = $this->createParent('parent');
        $credits = app(AiCreditService::class);

        try {
            $credits->useCredits($user, 1, 'test:empty', 'Analysis test');
            $this->fail('Expected insufficient credits to be rejected.');
        } catch (DomainException $exception) {
            $this->assertSame('Insufficient AI credits.', $exception->getMessage());
        }

        try {
            $credits->addCredits($user, -1, 'test:invalid', 'Invalid amount');
            $this->fail('Expected a negative amount to be rejected.');
        } catch (InvalidArgumentException) {
            $this->assertSame(0, $credits->balance($user));
            $this->assertDatabaseCount('ai_credit_transactions', 0);
        }
    }

    public function test_retries_return_the_original_transaction_without_charging_again(): void
    {
        $user = $this->createParent('parent');
        $credits = app(AiCreditService::class);
        $credit = $credits->addCredits($user, 1, 'test:credit-retry', 'Credit test');
        $debit = $credits->useCredits($user, 1, 'test:debit-retry', 'Analysis test');

        $this->assertSame($credit->id, $credits->addCredits($user, 1, 'TEST:CREDIT-RETRY', 'Credit retry')->id);
        $this->assertSame($debit->id, $credits->useCredits($user, 1, 'test:debit-retry', 'Analysis retry')->id);
        $this->assertSame(0, $credits->balance($user));
        $this->assertDatabaseCount('ai_credit_transactions', 2);
    }

    public function test_a_reference_cannot_be_reused_for_another_operation_or_account(): void
    {
        $user = $this->createParent('parent');
        $other = $this->createParent('other');
        $credits = app(AiCreditService::class);
        $credits->addCredits($user, 1, 'test:unique', 'Original credit');

        foreach ([
            fn () => $credits->addCredits($user, 2, 'test:unique', 'Different amount'),
            fn () => $credits->useCredits($user, 1, 'test:unique', 'Different type'),
            fn () => $credits->addCredits($other, 1, 'test:unique', 'Different account'),
        ] as $operation) {
            try {
                $operation();
                $this->fail('Expected a conflicting reference to be rejected.');
            } catch (DomainException $exception) {
                $this->assertSame('Credit transaction reference is already in use.', $exception->getMessage());
            }
        }

        $this->assertSame(1, $credits->balance($user));
        $this->assertSame(0, $credits->balance($other));
        $this->assertDatabaseCount('ai_credit_transactions', 1);
    }

    public function test_a_failed_history_write_rolls_back_the_balance_change(): void
    {
        $user = $this->createParent('parent');
        $credits = app(AiCreditService::class);
        $credits->addCredits($user, 5, 'test:opening', 'Credit test');
        AiCreditTransaction::creating(fn () => throw new RuntimeException('History write failed.'));

        try {
            $credits->useCredits($user, 1, 'test:rollback', 'Analysis test');
            $this->fail('Expected the history write to fail.');
        } catch (RuntimeException $exception) {
            $this->assertSame('History write failed.', $exception->getMessage());
        }

        $this->assertSame(5, $credits->balance($user));
        $this->assertDatabaseCount('ai_credit_transactions', 1);
    }

    public function test_recorded_transactions_cannot_be_edited_or_deleted_through_the_model(): void
    {
        $user = $this->createParent('parent');
        $entry = app(AiCreditService::class)->addCredits($user, 1, 'test:immutable', 'Original entry');
        $entry->description = 'Modified entry';

        foreach ([fn () => $entry->save(), fn () => $entry->delete()] as $operation) {
            try {
                $operation();
                $this->fail('Expected recorded history to be protected.');
            } catch (LogicException $exception) {
                $this->assertSame('Credit transactions are append-only.', $exception->getMessage());
            }
        }

        $this->assertSame('Original entry', $entry->fresh()->description);
    }

    private function createParent(string $name): User
    {
        return User::create([
            'name' => $name,
            'email' => $name.'@example.test',
            'password' => 'unused-password',
            'role' => 'parent',
        ]);
    }
}
