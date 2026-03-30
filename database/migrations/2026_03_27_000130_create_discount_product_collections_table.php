<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('discount_product_collections', function (Blueprint $table) {
            $table->foreignUuid('discount_id')->constrained('discounts')->cascadeOnDelete();
            $table->foreignUuid('product_collection_id');
            $table->primary(['discount_id', 'product_collection_id'], 'discount_product_colls_primary');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('discount_product_collections');
    }
};
