<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('discounts', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->string('title', 120)->nullable();
            $table->string('code', 20)->unique()->nullable();
            $table->dateTime('start_date')->nullable();
            $table->dateTime('end_date')->nullable();
            $table->integer('quantity')->nullable();
            $table->unsignedInteger('total_used')->default(0);
            $table->double('value')->nullable();
            $table->string('type', 60)->default('coupon');
            $table->boolean('can_use_with_promotion')->default(false);
            $table->boolean('can_use_with_flash_sale')->default(false);
            $table->string('discount_on', 20)->nullable();
            $table->unsignedInteger('product_quantity')->nullable();
            $table->string('type_option', 100)->default('amount');
            $table->string('target', 100)->default('all-orders');
            $table->decimal('min_order_price', 15, 2)->nullable();
            $table->boolean('apply_via_url')->default(false);
            $table->boolean('display_at_checkout')->default(false);
            $table->foreignUuid('store_id')->nullable();
            $table->string('description', 400)->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('discounts');
    }
};
