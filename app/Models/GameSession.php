<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Relations\HasOne;
use App\Models\Anak;
use App\Models\Game;

class GameSession extends Model
{
    protected $fillable = [
        'anak_id',
        'game_id',
        'durasi',
        'skor',
        'akurasi',
        'fase',
        'response_time',
        'ai_message',
    ];

    public function getAiMessageAttribute(?string $value): ?string
    {
        return $value === null ? null : str_replace('**', '', $value);
    }

    public function scopeOwnedBy(Builder $query, User $user): Builder
    {
        return $query->whereHas('anak', fn (Builder $anak) => $anak->where('user_id', $user->getKey()));
    }

    public function latestAiAttempt(): HasOne
    {
        return $this->hasOne(GameAiAnalysisAttempt::class)->latestOfMany();
    }

    public function hasAiReport(): bool
    {
        return filled($this->ai_message);
    }

    public function aiStatus(): string
    {
        if ($this->hasAiReport()) {
            return GameAiAnalysisAttempt::SUCCEEDED;
        }

        $attempt = $this->latestAiAttempt;
        if ($attempt?->status === GameAiAnalysisAttempt::PROCESSING && $attempt->hasExpired()) {
            return 'expired';
        }

        return $attempt?->status ?? 'not_requested';
    }

    public function aiStatusLabel(): string
    {
        return match ($this->aiStatus()) {
            GameAiAnalysisAttempt::SUCCEEDED => 'Laporan tersedia',
            GameAiAnalysisAttempt::PROCESSING => 'Analisis sedang diproses',
            GameAiAnalysisAttempt::FAILED => 'Analisis gagal',
            'expired' => 'Analisis terhenti',
            default => 'Belum dianalisis',
        };
    }

    public function anak()
    {
        return $this->belongsTo(Anak::class);
    }

    public function game()
    {
        return $this->belongsTo(Game::class);
    }
}
