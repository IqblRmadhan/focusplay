<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        DB::table('games')
            ->where('slug', 'pasang-kartu')
            ->update(['nama_game' => 'Kartu Ingatan']);
    }

    public function down(): void
    {
        DB::table('games')
            ->where('slug', 'pasang-kartu')
            ->update(['nama_game' => 'Pasang Kartu']);
    }
};
