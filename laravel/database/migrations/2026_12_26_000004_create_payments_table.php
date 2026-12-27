<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('payments')) {
            return;
        }

        Schema::create('payments', function (Blueprint $table) {
            $table->id();
            $table->foreignId('order_id')->constrained('orders')->cascadeOnDelete();
            $table->string('provider', 40)->index(); // cod, razorpay
            $table->string('provider_order_id', 120)->nullable()->index();
            $table->string('provider_payment_id', 120)->nullable()->unique();
            $table->string('provider_signature', 255)->nullable();
            $table->decimal('amount', 10, 2);
            $table->string('currency', 8)->default('INR');
            $table->string('status', 32)->default('pending')->index(); // pending, authorized, captured, paid, failed, refunded
            $table->json('payload')->nullable();
            $table->timestamp('paid_at')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('payments');
    }
};
