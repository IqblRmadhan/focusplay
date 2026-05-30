<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\User;
use App\Models\GameSession;
use App\Models\GameSetting;

class Anak extends Model
{
    protected $fillable = [
        'user_id',
        'nama',
        'usia',
        'karakter',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function gameSessions()
    {
        return $this->hasMany(GameSession::class);
    }

    public function gameSetting()
    {
        return $this->hasOne(GameSetting::class);
    }
}
