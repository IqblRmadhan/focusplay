<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasOne;

class PremiumOrder extends Model
{
    public const PENDING_PAYMENT = 'pending_payment';
    public const PENDING_VERIFICATION = 'pending_verification';
    public const APPROVED = 'approved';
    public const REJECTED = 'rejected';

    public const STATUS_LABELS = [
        self::PENDING_PAYMENT => 'Menunggu bukti pembayaran',
        self::PENDING_VERIFICATION => 'Menunggu pemeriksaan admin',
        self::APPROVED => 'Disetujui',
        self::REJECTED => 'Ditolak',
    ];

    protected $hidden = ['payment_proof_path'];

    protected function casts(): array
    {
        return [
            'price' => 'integer',
            'credits' => 'integer',
            'claimed_paid_at' => 'immutable_datetime',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function review(): HasOne
    {
        return $this->hasOne(PremiumOrderReview::class);
    }

    public function acceptsProof(): bool
    {
        return $this->status === self::PENDING_PAYMENT && $this->payment_proof_path === null;
    }

    public function statusLabel(): string
    {
        return self::STATUS_LABELS[$this->status];
    }
}
