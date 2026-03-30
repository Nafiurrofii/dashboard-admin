<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('flash_sale_products', function (Blueprint $table) {
            $table->foreignUuid('flash_sale_id')->constrained('flash_sales')->cascadeOnDelete();
            $table->foreignUuid('product_id'); // We don't have product table yet
            $table->double('price')->nullable();
            $table->unsignedInteger('quantity')->nullable();
            $table->unsignedInteger('sold')->default(0);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('flash_sale_products');
    }
};
