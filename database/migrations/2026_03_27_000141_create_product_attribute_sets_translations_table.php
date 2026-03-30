<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('product_attribute_sets_translations', function (Blueprint $table) {
            $table->string('lang_code');
            $table->foreignUuid('product_attribute_sets_id')->constrained('product_attribute_sets')->cascadeOnDelete()->name('prod_attr_sets_id_foreign');
            $table->string('title')->nullable();
            $table->primary(['lang_code', 'product_attribute_sets_id'], 'prod_attr_sets_trans_primary');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('product_attribute_sets_translations');
    }
};
