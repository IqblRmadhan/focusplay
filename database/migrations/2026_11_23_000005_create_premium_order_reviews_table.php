<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('premium_order_reviews', function (Blueprint $table) {
            $table->id();
            $table->foreignId('premium_order_id')->unique()->constrained();
            $table->foreignId('admin_id')->constrained('users');
            $table->enum('decision', ['approved', 'rejected']);
            $table->unsignedInteger('verified_amount')->nullable();
            $table->timestamp('merchant_paid_at')->nullable();
            $table->string('merchant_reference', 191)->nullable()->unique();
            $table->boolean('merchant_confirmed')->default(false);
            $table->text('verification_notes')->nullable();
            $table->text('rejection_reason')->nullable();
            $table->dateTime('decided_at');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('premium_order_reviews');
    }
};
