<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('product_up_sale_relations', function (Blueprint $table) {
            $table->foreignUuid('from_product_id')->constrained('products')->cascadeOnDelete();
            $table->foreignUuid('to_product_id')->constrained('products')->cascadeOnDelete();
            
            $table->primary(['from_product_id', 'to_product_id'], 'prod_up_sale_rels_primary');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('product_up_sale_relations');
    }
};
