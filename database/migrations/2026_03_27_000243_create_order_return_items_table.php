<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('order_return_items', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->foreignUuid('order_return_id')->constrained('order_returns')->cascadeOnDelete()->comment('Order return id');
            $table->foreignUuid('order_product_id')->comment('Order product id');
            $table->foreignUuid('product_id')->comment('Product id');
            $table->string('product_name');
            $table->string('product_image')->nullable();
            $table->integer('qty')->comment('Quantity return');
            $table->decimal('price', 15, 2)->comment('Price Product');
            $table->text('reason')->nullable();
            $table->decimal('refund_amount', 12, 2)->default(0.00);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('order_return_items');
    }
};
