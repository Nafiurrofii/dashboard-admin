<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('product_collection_products', function (Blueprint $table) {
            $table->foreignUuid('product_collection_id')->constrained('product_collections')->cascadeOnDelete()->name('prod_coll_prods_coll_id_foreign');
            $table->foreignUuid('product_id')->constrained('products')->cascadeOnDelete()->name('prod_coll_prods_prod_id_foreign');
            
            $table->primary(['product_id', 'product_collection_id'], 'prod_coll_prods_primary');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('product_collection_products');
    }
};
