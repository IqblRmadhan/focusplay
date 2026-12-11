<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Database\Eloquent\Relations\HasMany;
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

    protected function casts(): array
    {
        return ['is_admin' => 'boolean'];
    }

    public function anaks()
    {
        return $this->hasMany(Anak::class);
    }

    public function aiCreditWallet(): HasOne
    {
        return $this->hasOne(AiCreditWallet::class);
    }

    public function premiumOrders(): HasMany
    {
        return $this->hasMany(PremiumOrder::class);
    }
}
