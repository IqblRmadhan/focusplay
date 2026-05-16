<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\Anak;

class GameSetting extends Model
{
    protected $fillable = [
        'anak_id',
        'fase',
        'batas_waktu',
    ];

    public function anak()
    {
        return $this->belongsTo(Anak::class);
    }
}