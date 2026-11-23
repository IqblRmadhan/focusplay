<?php

namespace App\Services;

use App\Models\AiCreditTransaction;
use App\Models\AiCreditWallet;
use App\Models\User;
use DomainException;
use Illuminate\Database\UniqueConstraintViolationException;
use InvalidArgumentException;
use OverflowException;

class AiCreditService
{
    public const ANALYSIS_COST = 1;

    private const MAX_BALANCE = 4_294_967_295;

    public function balance(User $user): int
    {
        return (int) $user->aiCreditWallet()->value('balance');
    }

    public function ensureWallet(User $user): AiCreditWallet
    {
        return $user->aiCreditWallet()->firstOrCreate();
    }

    public function hasEnoughCredits(User $user, int $amount = self::ANALYSIS_COST): bool
    {
        $this->validateAmount($amount);

        return $this->balance($user) >= $amount;
    }

    public function addCredits(User $user, int $amount, string $reference, string $description): AiCreditTransaction
    {
        return $this->record($user, 'credit', $amount, $reference, $description);
    }

    public function useCredits(User $user, int $amount, string $reference, string $description): AiCreditTransaction
    {
        return $this->record($user, 'debit', $amount, $reference, $description);
    }

    private function record(User $user, string $type, int $amount, string $reference, string $description): AiCreditTransaction
    {
        $this->validateAmount($amount);

        $reference = strtolower(trim($reference));
        if (! preg_match('/\A[a-z0-9:_-]{1,191}\z/', $reference)) {
            throw new InvalidArgumentException('Invalid credit transaction reference.');
        }

        $wallet = $this->ensureWallet($user);
        $transactions = $wallet->transactions()->getRelated();

        try {
            return $wallet->getConnection()->transaction(function () use ($wallet, $transactions, $type, $amount, $reference, $description) {
                $lockedWallet = $wallet->newQuery()->lockForUpdate()->findOrFail($wallet->getKey());
                $existing = $transactions->newQuery()->where('reference', $reference)->first();

                if ($existing !== null) {
                    return $this->replay($existing, $lockedWallet, $type, $amount);
                }

                $before = $lockedWallet->balance;
                $after = $type === 'credit' ? $before + $amount : $before - $amount;

                if ($after < 0) {
                    throw new DomainException('Insufficient AI credits.');
                }
                if ($after > self::MAX_BALANCE) {
                    throw new OverflowException('AI credit balance exceeds the maximum.');
                }

                $lockedWallet->balance = $after;
                $lockedWallet->save();

                return $lockedWallet->transactions()->forceCreate([
                    'type' => $type,
                    'amount' => $amount,
                    'balance_before' => $before,
                    'balance_after' => $after,
                    'reference' => $reference,
                    'description' => $description,
                ]);
            }, attempts: 3);
        } catch (UniqueConstraintViolationException $exception) {
            // A different wallet can claim the reference after the initial lookup.
            $existing = $transactions->newQuery()->useWritePdo()->where('reference', $reference)->first();
            if ($existing === null) {
                throw $exception;
            }

            return $this->replay($existing, $wallet, $type, $amount);
        }
    }

    private function replay(AiCreditTransaction $existing, AiCreditWallet $wallet, string $type, int $amount): AiCreditTransaction
    {
        if ($existing->ai_credit_wallet_id !== $wallet->getKey() || $existing->type !== $type || $existing->amount !== $amount) {
            throw new DomainException('Credit transaction reference is already in use.');
        }

        return $existing;
    }

    private function validateAmount(int $amount): void
    {
        if ($amount < 1 || $amount > self::MAX_BALANCE) {
            throw new InvalidArgumentException('Credit amount is outside the supported range.');
        }
    }
}
