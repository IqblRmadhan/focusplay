<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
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

    public function anak()
    {
        return $this->belongsTo(Anak::class);
    }

    public function game()
    {
        return $this->belongsTo(Game::class);
    }
}
