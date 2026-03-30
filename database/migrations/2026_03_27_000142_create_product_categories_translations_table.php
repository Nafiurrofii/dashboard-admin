<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('product_categories_translations', function (Blueprint $table) {
            $table->string('lang_code');
            $table->foreignUuid('product_categories_id')->constrained('product_categories')->cascadeOnDelete()->name('prod_categs_id_foreign');
            $table->string('name')->nullable();
            $table->mediumText('description')->nullable();
            $table->primary(['lang_code', 'product_categories_id'], 'prod_categs_trans_primary');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('product_categories_translations');
    }
};
