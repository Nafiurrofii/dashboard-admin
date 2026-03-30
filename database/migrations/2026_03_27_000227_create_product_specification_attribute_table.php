<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('product_specification_attribute', function (Blueprint $table) {
            $table->foreignUuid('product_id')->constrained('products')->cascadeOnDelete();
            $table->foreignUuid('attribute_id')->index();
            $table->text('value')->nullable();
            $table->boolean('hidden')->default(false);
            $table->tinyInteger('order')->default(0);
            
            $table->primary(['product_id', 'attribute_id'], 'prod_spec_attr_primary');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('product_specification_attribute');
    }
};
