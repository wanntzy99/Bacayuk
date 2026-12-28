<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('orders', function (Blueprint $table) {
            $table->id();
            $table->string('order_number', 40)->unique();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->foreignId('promo_id')->nullable()->constrained()->nullOnDelete();
            $table->string('promo_code', 50)->nullable();

            $table->string('recipient_name');
            $table->string('recipient_phone', 25);
            $table->text('shipping_address');
            $table->string('shipping_city', 100);
            $table->string('shipping_postal_code', 10);
            $table->string('shipping_zone', 80);
            $table->string('shipping_courier', 80);
            $table->unsignedInteger('shipping_cost');

            $table->unsignedInteger('subtotal');
            $table->unsignedInteger('discount_amount')->default(0);
            $table->unsignedInteger('total_amount');

            $table->string('payment_method', 40)->default('bank_transfer');
            $table->string('bank_name', 40)->nullable();
            $table->string('sender_bank', 60)->nullable();
            $table->string('sender_account_name', 120)->nullable();
            $table->string('payment_proof')->nullable();
            $table->timestamp('payment_confirmed_at')->nullable();

            $table->enum('status', [
                'pending_payment',
                'awaiting_verification',
                'processing',
                'shipped',
                'completed',
                'cancelled',
            ])->default('pending_payment');

            $table->string('tracking_number', 80)->nullable()->index();
            $table->text('notes')->nullable();
            $table->text('admin_notes')->nullable();
            $table->timestamp('verified_at')->nullable();
            $table->timestamp('shipped_at')->nullable();
            $table->timestamp('completed_at')->nullable();
            $table->timestamps();

            $table->index(['user_id', 'status']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('orders');
    }
};
