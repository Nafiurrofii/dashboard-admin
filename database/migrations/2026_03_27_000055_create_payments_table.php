<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('payments', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->string('currency', 120)->nullable();
            $table->foreignUuid('user_id')->default(0);
            $table->string('charge_id', 191)->nullable();
            $table->string('payment_channel', 60)->nullable();
            $table->string('description', 400)->nullable();
            $table->decimal('amount', 15, 2)->unsigned();
            $table->foreignUuid('order_id')->nullable();
            $table->string('status', 60)->default('pending');
            $table->string('payment_type', 191)->default('confirm');
            $table->foreignUuid('customer_id')->nullable();
            $table->decimal('refunded_amount', 15, 2)->unsigned()->nullable();
            $table->string('refund_note', 191)->nullable();
            $table->string('customer_type', 191)->nullable();
            $table->mediumText('metadata')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('payments');
    }
};
