<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('product_category_product', function (Blueprint $table) {
            $table->foreignUuid('category_id')->constrained('product_categories')->cascadeOnDelete();
            $table->foreignUuid('product_id')->constrained('products')->cascadeOnDelete();
            
            $table->primary(['product_id', 'category_id'], 'prod_cat_prod_primary');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('product_category_product');
    }
};
