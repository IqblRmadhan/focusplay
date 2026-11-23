<?php

namespace App\Services;

use App\Models\PremiumOrder;
use App\Models\User;
use Carbon\CarbonImmutable;
use Illuminate\Database\UniqueConstraintViolationException;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class PremiumPaymentReviewService
{
    public function __construct(private AiCreditService $credits) {}

    public function approve(PremiumOrder $order, User $admin, array $verification): void
    {
        DB::transaction(function () use ($order, $admin, $verification) {
            $locked = $this->pendingOrder($order);
            if ((int) $verification['verified_amount'] !== $locked->price) {
                throw ValidationException::withMessages(['verified_amount' => 'Nominal di GoPay Merchant harus sama dengan total pesanan.']);
            }

            $paidAt = CarbonImmutable::createFromFormat('!Y-m-d\TH:i', $verification['merchant_paid_at'], 'Asia/Makassar');
            if ($paidAt->isFuture()) {
                throw ValidationException::withMessages(['merchant_paid_at' => 'Waktu transaksi tidak boleh melebihi waktu sekarang.']);
            }
            if ($paidAt->lt($locked->created_at->copy()->startOfMinute())) {
                throw ValidationException::withMessages(['merchant_paid_at' => 'Waktu transaksi mendahului pembuatan pesanan. Periksa transaksi yang dipilih.']);
            }

            // Serialize approvals for one buyer before the credit service creates or locks their wallet.
            $buyer = $locked->user()->lockForUpdate()->firstOrFail();
            $reference = isset($verification['merchant_reference'])
                ? strtolower(trim($verification['merchant_reference']))
                : null;

            try {
                $locked->review()->forceCreate([
                    'admin_id' => $admin->id,
                    'decision' => PremiumOrder::APPROVED,
                    'verified_amount' => $locked->price,
                    'merchant_paid_at' => $paidAt->setTimezone(config('app.timezone')),
                    'merchant_reference' => $reference,
                    'merchant_confirmed' => true,
                    'verification_notes' => $verification['verification_notes'] ?? null,
                    'decided_at' => now(),
                ]);
            } catch (UniqueConstraintViolationException $exception) {
                if ($reference === null) {
                    throw $exception;
                }

                throw ValidationException::withMessages(['merchant_reference' => 'Referensi merchant sudah dipakai untuk pesanan lain.']);
            }

            $this->credits->addCredits(
                $buyer,
                $locked->credits,
                'premium-order:'.$locked->id,
                'Pembayaran Premium '.$locked->order_number.' disetujui.',
            );
            $locked->forceFill(['status' => PremiumOrder::APPROVED])->saveOrFail();
        }, attempts: 3);
    }

    public function reject(PremiumOrder $order, User $admin, string $reason): void
    {
        DB::transaction(function () use ($order, $admin, $reason) {
            $locked = $this->pendingOrder($order);
            $locked->review()->forceCreate([
                'admin_id' => $admin->id,
                'decision' => PremiumOrder::REJECTED,
                'rejection_reason' => $reason,
                'decided_at' => now(),
            ]);
            $locked->forceFill(['status' => PremiumOrder::REJECTED])->saveOrFail();
        }, attempts: 3);
    }

    private function pendingOrder(PremiumOrder $order): PremiumOrder
    {
        $locked = PremiumOrder::query()->lockForUpdate()->findOrFail($order->id);
        if ($locked->status !== PremiumOrder::PENDING_VERIFICATION) {
            throw ValidationException::withMessages(['order' => 'Hanya pesanan yang menunggu verifikasi yang dapat diproses.']);
        }

        return $locked;
    }
}
