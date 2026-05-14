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
    Schema::create('game_settings', function (Blueprint $table) {
        $table->id();
        $table->foreignId('anak_id')->constrained('anaks')->onDelete('cascade');
        $table->integer('batas_waktu')->default(60);
        $table->integer('fase_awal')->default(1);
        $table->float('kecepatan_objek')->default(1.0);
        $table->timestamps();
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('game_settings');
    }
};
