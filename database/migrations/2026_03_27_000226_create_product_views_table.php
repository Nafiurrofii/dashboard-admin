<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('product_views', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->foreignUuid('product_id')->constrained('products')->cascadeOnDelete();
            $table->integer('views')->default(1);
            $table->date('date')->default('2025-02-25');
            
            $table->unique(['product_id', 'date'], 'prod_views_prod_date_unique');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('product_views');
    }
};
