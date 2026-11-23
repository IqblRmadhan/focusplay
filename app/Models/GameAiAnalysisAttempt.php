<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class GameAiAnalysisAttempt extends Model
{
    public const PROCESSING = 'processing';
    public const SUCCEEDED = 'succeeded';
    public const FAILED = 'failed';

    public $timestamps = false;

    protected function casts(): array
    {
        return [
            'started_at' => 'immutable_datetime',
            'expires_at' => 'immutable_datetime',
            'finished_at' => 'immutable_datetime',
            'credits_reserved' => 'integer',
        ];
    }

    public function hasExpired(): bool
    {
        return $this->expires_at->lte(now());
    }
}
