<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('product_variation_items', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->foreignUuid('attribute_id');
            $table->foreignUuid('variation_id')->constrained('product_variations')->cascadeOnDelete();
            
            $table->unique(['attribute_id', 'variation_id'], 'prod_var_items_attr_var_unique');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('product_variation_items');
    }
};
