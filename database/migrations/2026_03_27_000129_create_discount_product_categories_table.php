<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('discount_product_categories', function (Blueprint $table) {
            $table->foreignUuid('discount_id')->constrained('discounts')->cascadeOnDelete();
            $table->foreignUuid('product_category_id'); // Table product_categories might not exist yet
            $table->primary(['discount_id', 'product_category_id'], 'discount_product_cats_primary');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('discount_product_categories');
    }
};
