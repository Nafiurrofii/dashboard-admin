<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('product_cross_sale_relations', function (Blueprint $table) {
            $table->foreignUuid('from_product_id')->constrained('products')->cascadeOnDelete();
            $table->foreignUuid('to_product_id')->constrained('products')->cascadeOnDelete();
            $table->boolean('is_variant')->default(false);
            $table->decimal('price', 15, 2)->default(0.00);
            $table->string('price_type')->default('fixed');
            $table->boolean('apply_to_all_variations')->default(true);
            
            $table->primary(['from_product_id', 'to_product_id'], 'prod_cross_sale_primary');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('product_cross_sale_relations');
    }
};
