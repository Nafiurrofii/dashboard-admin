<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('product_with_attribute_set', function (Blueprint $table) {
            $table->foreignUuid('attribute_set_id');
            $table->foreignUuid('product_id')->constrained('products')->cascadeOnDelete();
            $table->unsignedTinyInteger('order')->default(0);
            
            $table->primary(['product_id', 'attribute_set_id'], 'prod_attr_set_primary');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('product_with_attribute_set');
    }
};
