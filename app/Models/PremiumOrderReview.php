<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use LogicException;

class PremiumOrderReview extends Model
{
    public $timestamps = false;

    protected function casts(): array
    {
        return [
            'verified_amount' => 'integer',
            'merchant_confirmed' => 'boolean',
            'merchant_paid_at' => 'immutable_datetime',
            'decided_at' => 'immutable_datetime',
        ];
    }

    protected static function booted(): void
    {
        static::updating(fn () => throw new LogicException('Payment reviews cannot be edited.'));
        static::deleting(fn () => throw new LogicException('Payment reviews cannot be deleted.'));
    }

    public function admin(): BelongsTo
    {
        return $this->belongsTo(User::class, 'admin_id');
    }
}
