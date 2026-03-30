<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('product_variations', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->foreignUuid('product_id')->nullable()->constrained('products')->cascadeOnDelete();
            $table->foreignUuid('configurable_product_id');
            $table->boolean('is_default')->default(false);
            
            $table->unique(['product_id', 'configurable_product_id'], 'prod_var_prod_config_unique');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('product_variations');
    }
};
