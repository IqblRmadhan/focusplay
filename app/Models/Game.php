<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\GameSession;

class Game extends Model
{
    protected $fillable = [
        'nama_game',
        'slug',
        'deskripsi',
    ];

    public function gameSessions()
    {
        return $this->hasMany(GameSession::class);
    }
}