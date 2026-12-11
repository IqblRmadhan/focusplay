<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('game_ai_analysis_attempts', function (Blueprint $table) {
            $table->id();
            $table->foreignId('game_session_id')->nullable()->constrained()->nullOnDelete();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->enum('status', ['processing', 'succeeded', 'failed']);
            $table->string('credit_reference', 100)->unique();
            $table->unsignedInteger('credits_reserved');
            $table->dateTime('started_at');
            $table->dateTime('expires_at');
            $table->dateTime('finished_at')->nullable();
            $table->string('failure_code', 40)->nullable();
            $table->index(['game_session_id', 'id']);
            $table->index(['status', 'expires_at']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('game_ai_analysis_attempts');
    }
};
