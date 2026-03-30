<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('discount_products', function (Blueprint $table) {
            $table->foreignUuid('discount_id')->constrained('discounts')->cascadeOnDelete();
            $table->foreignUuid('product_id'); // We don't have the table yet in this list
            $table->primary(['discount_id', 'product_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('discount_products');
    }
};
