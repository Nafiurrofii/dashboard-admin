<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('customer_recently_viewed_products', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->foreignUuid('customer_id')->constrained('customers')->cascadeOnDelete();
            $table->foreignUuid('product_id'); // we don't know the exact product table name so use foreignId loosely
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('customer_recently_viewed_products');
    }
};
