<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('grouped_products', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->foreignUuid('parent_product_id');
            $table->foreignUuid('product_id');
            $table->integer('fixed_qty')->default(1);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('grouped_products');
    }
};
