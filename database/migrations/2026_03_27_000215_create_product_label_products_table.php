<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('product_label_products', function (Blueprint $table) {
            $table->foreignUuid('product_label_id')->constrained('product_labels')->cascadeOnDelete()->name('prod_lbl_prods_lbl_id_foreign');
            $table->foreignUuid('product_id')->constrained('products')->cascadeOnDelete()->name('prod_lbl_prods_prod_id_foreign');
            
            $table->primary(['product_label_id', 'product_id'], 'prod_label_prods_primary');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('product_label_products');
    }
};
