<?php

namespace Tests\Feature;

use App\Models\PremiumOrder;
use App\Models\User;
use App\Services\AiCreditService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use RuntimeException;
use Tests\TestCase;

class AdminPaymentTest extends TestCase
{
    use RefreshDatabase;

    public function test_guest_and_ordinary_user_cannot_access_any_admin_operation(): void
    {
        $buyer = $this->account('buyer');
        $order = $this->order($buyer, 'FP-EXISTS');
        $ordinary = $this->account('ordinary');
        $ordinary->role = 'admin';
        $ordinary->save();

        $this->get(route('admin.dashboard'))->assertRedirect(route('login'));
        $this->actingAs($ordinary)->get(route('admin.dashboard'))->assertForbidden();
        $this->get(route('admin.payments.index'))->assertForbidden();
        foreach ([$order->order_number, 'FP-MISSING'] as $number) {
            $this->get(route('admin.payments.show', $number))->assertForbidden();
            $this->get(route('admin.payments.proof', $number))->assertForbidden();
            $this->post(route('admin.payments.approve', $number), $this->verification())->assertForbidden();
            $this->post(route('admin.payments.reject', $number), ['rejection_reason' => 'test'])->assertForbidden();
        }
        $this->get(route('dashboard'))->assertOk()->assertDontSee('Dashboard Admin');
        $this->assertSame('pending_verification', $order->fresh()->status);
        $this->assertDatabaseCount('premium_order_reviews', 0);
    }

    public function test_admin_can_view_stats_search_filter_and_open_payment_details(): void
    {
        $admin = $this->account('reviewer', true);
        $buyer = $this->account('buyer');
        $order = $this->order($buyer, 'FP-SEARCH');
        $other = $this->order($this->account('other'), 'FP-OTHER', 'approved');
        $this->order($buyer, 'FP-PENDING', 'pending_payment');
        $this->order($buyer, 'FP-REJECTED', 'rejected');

        $this->actingAs($admin)->get(route('dashboard'))->assertOk()->assertSee('Dashboard Admin');
        $this->get(route('admin.dashboard'))->assertOk()->assertSee('Rp29.900')
            ->assertViewHas('total', 4)->assertViewHas('revenue', 29900);
        $this->get(route('admin.payments.index', ['search' => $buyer->email, 'status' => 'pending_verification']))
            ->assertOk()->assertSee($order->order_number)->assertDontSee($other->order_number)->assertDontSee('FP-PENDING');
        $this->get(route('admin.payments.index', ['search' => $other->order_number]))
            ->assertOk()->assertSee($other->order_number)->assertDontSee($order->order_number);
        $this->get(route('admin.payments.show', $order->order_number))->assertOk()
            ->assertSee($buyer->email)->assertSee('GoPay Merchant')->assertSee('name="_token"', false);
    }

    public function test_only_admin_can_stream_private_payment_proof(): void
    {
        Storage::fake('local');
        $buyer = $this->account('buyer');
        $order = $this->order($buyer, 'FP-PROOF');
        $path = UploadedFile::fake()->image('receipt.png')->store('premium/proofs', 'local');
        $order->payment_proof_path = $path;
        $order->save();
        $proof = route('admin.payments.proof', $order->order_number);

        $this->get($proof)->assertRedirect(route('login'));
        $this->actingAs($buyer)->get($proof)->assertForbidden();
        $this->assertContains($this->get('/storage/'.$path)->getStatusCode(), [403, 404]);
        $this->actingAs($this->account('reviewer', true))->get($proof)->assertOk()
            ->assertHeader('Content-Type', 'image/png')
            ->assertHeader('X-Content-Type-Options', 'nosniff')
            ->assertHeader('Cache-Control', 'no-store, private');
        $this->assertSame(Storage::disk('local')->get($path), $this->get($proof)->streamedContent());
    }

    public function test_approval_grants_snapshot_credits_once_and_is_visible_to_the_buyer(): void
    {
        $admin = $this->account('reviewer', true);
        $buyer = $this->account('buyer');
        $order = $this->order($buyer, 'FP-APPROVE');
        $detail = route('admin.payments.show', $order->order_number);
        $approve = route('admin.payments.approve', $order->order_number);
        config(['premium.packages.family.credits' => 999, 'premium.packages.family.price' => 1]);

        $this->actingAs($admin)->from($detail)->post($approve, $this->verification() + [
            'credits' => 10000, 'price' => 1, 'status' => 'rejected', 'admin_id' => $buyer->id,
        ])->assertRedirect($detail)->assertSessionHas('admin_success');

        $this->assertSame('approved', $order->fresh()->status);
        $this->assertDatabaseHas('premium_order_reviews', [
            'premium_order_id' => $order->id, 'admin_id' => $admin->id, 'decision' => 'approved',
            'verified_amount' => 29900, 'merchant_reference' => 'merchant-1', 'merchant_confirmed' => true,
        ]);
        $this->assertDatabaseHas('ai_credit_transactions', [
            'reference' => 'premium-order:'.$order->id, 'type' => 'credit', 'amount' => 20,
        ]);
        $this->get($detail)->assertOk()->assertSee('Catatan keputusan')->assertSee($admin->email);
        $this->from($detail)->post($approve, $this->verification())->assertSessionHasErrors('order');
        $this->from($detail)->post(route('admin.payments.reject', $order->order_number), [
            'rejection_reason' => 'Permintaan setelah disetujui.',
        ])->assertSessionHasErrors('order');
        $this->assertDatabaseCount('ai_credit_transactions', 1);
        $this->assertDatabaseCount('premium_order_reviews', 1);

        $this->actingAs($buyer)->get(route('dashboard'))->assertOk()->assertSeeText('20 kredit');
        $this->get(route('premium.index'))->assertOk()->assertSeeText('20 kredit');
        $this->get(route('premium.orders.index'))->assertOk()
            ->assertSee('20 kredit AI ditambahkan')->assertDontSee('Catatan internal khusus admin');
    }

    public function test_approval_requires_matching_amount_and_explicit_merchant_confirmation(): void
    {
        $this->actingAs($this->account('reviewer', true));
        $order = $this->order($this->account('buyer'), 'FP-MISMATCH');
        $url = route('admin.payments.approve', $order->order_number);

        $this->postJson($url, array_replace($this->verification(), ['verified_amount' => 1, 'price' => 1]))
            ->assertUnprocessable()->assertJsonValidationErrors('verified_amount');
        $this->postJson($url, array_replace($this->verification(), ['merchant_confirmed' => '0']))
            ->assertUnprocessable()->assertJsonValidationErrors('merchant_confirmed');
        $this->postJson($url, array_replace($this->verification(), ['merchant_paid_at' => now()->subDay()->format('Y-m-d\TH:i')]))
            ->assertUnprocessable()->assertJsonValidationErrors('merchant_paid_at');
        $waiting = $this->order($order->user, 'FP-WAITING', 'pending_payment');
        $this->postJson(route('admin.payments.approve', $waiting->order_number), $this->verification())
            ->assertUnprocessable()->assertJsonValidationErrors('order');
        $this->assertSame('pending_verification', $order->fresh()->status);
        $this->assertDatabaseCount('premium_order_reviews', 0);
        $this->assertDatabaseCount('ai_credit_transactions', 0);
    }

    public function test_merchant_reference_cannot_credit_multiple_orders(): void
    {
        $this->actingAs($this->account('reviewer', true));
        $first = $this->order($this->account('buyer'), 'FP-FIRST');
        $second = $this->order($this->account('other'), 'FP-SECOND');
        $this->post(route('admin.payments.approve', $first->order_number), $this->verification())->assertRedirect();
        $this->postJson(route('admin.payments.approve', $second->order_number), array_replace($this->verification(), [
            'merchant_reference' => ' merchant-1 ',
        ]))->assertUnprocessable()->assertJsonValidationErrors('merchant_reference');
        $this->assertSame('pending_verification', $second->fresh()->status);
        $this->assertSame(0, app(AiCreditService::class)->balance($second->user));
        $this->assertDatabaseCount('premium_order_reviews', 1);
        $this->assertDatabaseCount('ai_credit_transactions', 1);
    }

    public function test_rejection_requires_a_reason_and_exposes_it_to_the_buyer_as_plain_text(): void
    {
        $admin = $this->account('reviewer', true);
        $buyer = $this->account('buyer');
        $order = $this->order($buyer, 'FP-REJECT');
        $url = route('admin.payments.reject', $order->order_number);
        $this->actingAs($admin)->postJson($url, [])->assertUnprocessable()->assertJsonValidationErrors('rejection_reason');

        $reason = 'Nominal berbeda <contoh>.';
        $this->post($url, ['rejection_reason' => $reason])->assertRedirect();
        $this->assertSame('rejected', $order->fresh()->status);
        $this->assertDatabaseHas('premium_order_reviews', [
            'premium_order_id' => $order->id, 'admin_id' => $admin->id, 'decision' => 'rejected', 'rejection_reason' => $reason,
        ]);
        $this->assertDatabaseCount('ai_credit_wallets', 0);
        $this->assertDatabaseCount('ai_credit_transactions', 0);
        $this->actingAs($buyer)->get(route('premium.orders.index'))->assertOk()->assertSee($reason);
        $this->get(route('premium.orders.show', $order->order_number))->assertOk()
            ->assertSee($reason)->assertDontSee($reason, false)->assertDontSee($admin->email);
    }

    public function test_credit_failure_rolls_back_the_order_audit_and_wallet(): void
    {
        $this->actingAs($this->account('reviewer', true));
        $buyer = $this->account('buyer');
        $order = $this->order($buyer, 'FP-ROLLBACK');
        $realCredits = app(AiCreditService::class);
        $this->mock(AiCreditService::class, function ($mock) use ($realCredits) {
            $mock->shouldReceive('addCredits')->once()->andReturnUsing(function (...$arguments) use ($realCredits) {
                $realCredits->addCredits(...$arguments);
                throw new RuntimeException('Simulated credit failure.');
            });
        });

        $this->post(route('admin.payments.approve', $order->order_number), $this->verification())->assertServerError();
        $this->assertSame('pending_verification', $order->fresh()->status);
        $this->assertDatabaseCount('premium_order_reviews', 0);
        $this->assertDatabaseCount('ai_credit_transactions', 0);
        $this->assertDatabaseCount('ai_credit_wallets', 0);
    }

    public function test_admin_grant_requires_interactive_confirmation_for_the_exact_firebase_uid(): void
    {
        $user = $this->account('buyer');
        $command = 'focusplay:grant-admin';
        $args = ['firebase_uid' => $user->firebase_uid];
        $question = "Berikan akses admin kepada {$user->email} (ID {$user->id})?";

        $this->artisan($command, $args + ['--no-interaction' => true])->assertFailed();
        $this->artisan($command, ['firebase_uid' => 'missing'])->assertFailed();
        $this->artisan($command, $args)->expectsConfirmation($question, 'no')->assertFailed();
        $this->assertFalse($user->fresh()->is_admin);
        $this->artisan($command, $args)->expectsConfirmation($question, 'yes')->assertSuccessful();
        $this->assertTrue($user->fresh()->is_admin);
    }

    private function account(string $name, bool $admin = false): User
    {
        $user = User::create([
            'name' => $name, 'email' => $name.'@example.test', 'firebase_uid' => $name.'-uid',
            'password' => 'unused-password',
        ]);
        if ($admin) {
            $user->is_admin = true;
            $user->save();
        }

        return $user->refresh();
    }

    private function order(User $buyer, string $number, string $status = 'pending_verification'): PremiumOrder
    {
        return $buyer->premiumOrders()->forceCreate([
            'order_number' => $number, 'package_code' => 'family', 'package_name' => 'Family',
            'price' => 29900, 'credits' => 20, 'status' => $status,
        ]);
    }

    private function verification(): array
    {
        return [
            'verified_amount' => 29900,
            'merchant_paid_at' => now('Asia/Makassar')->format('Y-m-d\TH:i'),
            'merchant_reference' => 'Merchant-1',
            'verification_notes' => 'Catatan internal khusus admin',
            'merchant_confirmed' => '1',
        ];
    }
}
