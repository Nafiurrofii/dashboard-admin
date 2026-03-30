<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('product_collections_translations', function (Blueprint $table) {
            $table->string('lang_code');
            $table->foreignUuid('product_collections_id')->constrained('product_collections')->cascadeOnDelete()->name('prod_colls_id_foreign');
            $table->string('name')->nullable();
            $table->string('description', 400)->nullable();
            $table->primary(['lang_code', 'product_collections_id'], 'prod_colls_trans_primary');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('product_collections_translations');
    }
};
