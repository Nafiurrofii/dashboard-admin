<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('orders', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->string('code')->unique()->nullable();
            $table->foreignUuid('user_id')->constrained()->cascadeOnDelete();
            $table->string('shipping_option', 60)->nullable();
            $table->string('shipping_method', 60)->default('default');
            $table->string('status', 120)->default('pending');
            $table->decimal('amount', 15, 2);
            $table->decimal('tax_amount', 15, 2)->nullable();
            $table->decimal('shipping_amount', 15, 2)->nullable();
            $table->text('description')->nullable();
            $table->string('coupon_code', 120)->nullable();
            $table->decimal('discount_amount', 15, 2)->nullable();
            $table->decimal('sub_total', 15, 2);
            $table->boolean('is_confirmed')->default(false);
            $table->string('discount_description')->nullable();
            $table->boolean('is_finished')->default(false)->nullable();
            $table->string('cancellation_reason')->nullable();
            $table->string('cancellation_reason_description')->nullable();
            $table->timestamp('completed_at')->nullable();
            $table->string('token', 120)->nullable();
            $table->foreignUuid('payment_id')->nullable();
            $table->foreignUuid('store_id')->nullable();
            $table->string('proof_file')->nullable();
            $table->text('private_notes')->nullable();
            $table->timestamps();

            $table->index(['user_id', 'status', 'created_at'], 'orders_uid_status_created_idx');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('orders');
    }
};
