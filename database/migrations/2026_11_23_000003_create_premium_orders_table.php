<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('premium_orders', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained();
            $table->string('order_number', 29)->unique();
            $table->string('package_code');
            $table->string('package_name');
            $table->unsignedInteger('price');
            $table->unsignedInteger('credits');
            $table->string('payment_method')->default('qris');
            $table->enum('status', ['pending_payment', 'pending_verification', 'approved', 'rejected'])->default('pending_payment');
            $table->string('payment_proof_path')->nullable();
            $table->timestamp('claimed_paid_at')->nullable();
            $table->timestamps();
            $table->index(['user_id', 'id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('premium_orders');
    }
};
