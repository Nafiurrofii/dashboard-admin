<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('order_product', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->foreignUuid('order_id')->constrained('orders')->cascadeOnDelete();
            $table->integer('qty');
            $table->decimal('price', 15, 2);
            $table->decimal('tax_amount', 15, 2);
            $table->text('options')->nullable();
            $table->text('product_options')->nullable()->comment('product option data');
            $table->foreignUuid('product_id')->nullable();
            $table->string('product_name');
            $table->string('product_image')->nullable();
            $table->double('weight')->default(0);
            $table->unsignedInteger('restock_quantity')->default(0);
            $table->string('product_type', 60)->default('physical');
            $table->integer('times_downloaded')->default(0);
            $table->char('license_code', 36)->nullable();
            $table->timestamp('downloaded_at')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('order_product');
    }
};
