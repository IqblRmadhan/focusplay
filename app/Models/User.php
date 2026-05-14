<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use App\Models\Anak;

class User extends Authenticatable
{
    use Notifiable;

    protected $fillable = [
        'name',
        'email',
        'password',
        'firebase_uid',
        'provider',
        'role',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    public function anaks()
    {
        return $this->hasMany(Anak::class);
    }
}