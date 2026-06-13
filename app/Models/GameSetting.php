<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\Anak;

class GameSetting extends Model
{
    protected $fillable = [
        'anak_id',
        'batas_waktu',
        'mode_adaptif',
        'naik_threshold',
        'turun_threshold',
        'fase_terkini',
    ];

    public function anak()
    {
        return $this->belongsTo(Anak::class);
    }
}