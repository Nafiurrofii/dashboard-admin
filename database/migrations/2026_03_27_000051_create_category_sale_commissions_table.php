<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('category_sale_commissions', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->foreignUuid('product_category_id')->unique();
            $table->decimal('commission_percentage', 8, 2)->default(0.00);
            // From schema NO TIMESTAMPS
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('category_sale_commissions');
    }
};
