<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('wish_lists', function (Blueprint $table) {
            $table->foreignUuid('customer_id');
            $table->foreignUuid('product_id')->constrained('products')->cascadeOnDelete();
            $table->timestamps();
            
            $table->primary(['customer_id', 'product_id']);
            $table->index(['product_id', 'customer_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('wish_lists');
    }
};
