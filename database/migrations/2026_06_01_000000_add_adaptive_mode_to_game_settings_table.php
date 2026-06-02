<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('game_settings', function (Blueprint $table) {
            $table->boolean('mode_adaptif')->default(false)->after('batas_waktu');
            $table->integer('naik_threshold')->default(5)->after('mode_adaptif');
            $table->integer('turun_threshold')->default(3)->after('naik_threshold');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('game_settings', function (Blueprint $table) {
            $table->dropColumn(['mode_adaptif', 'naik_threshold', 'turun_threshold']);
        });
    }
};
