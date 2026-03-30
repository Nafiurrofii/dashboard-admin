<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('product_labels_translations', function (Blueprint $table) {
            $table->string('lang_code');
            $table->foreignUuid('product_labels_id')->constrained('product_labels')->cascadeOnDelete()->name('prod_labels_id_foreign');
            $table->string('name')->nullable();
            $table->string('description', 400)->nullable();
            $table->primary(['lang_code', 'product_labels_id'], 'prod_labels_trans_primary');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('product_labels_translations');
    }
};
