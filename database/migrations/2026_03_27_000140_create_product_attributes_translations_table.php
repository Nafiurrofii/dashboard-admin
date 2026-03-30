<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('product_attributes_translations', function (Blueprint $table) {
            $table->string('lang_code');
            $table->foreignUuid('product_attributes_id')->constrained('product_attributes')->cascadeOnDelete()->name('prod_attrs_id_foreign');
            $table->string('title')->nullable();
            $table->primary(['lang_code', 'product_attributes_id'], 'prod_attrs_trans_primary');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('product_attributes_translations');
    }
};
