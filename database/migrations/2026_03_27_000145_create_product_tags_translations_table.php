<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('product_tags_translations', function (Blueprint $table) {
            $table->string('lang_code');
            $table->foreignUuid('product_tags_id')->constrained('product_tags')->cascadeOnDelete();
            $table->string('name')->nullable();
            $table->primary(['lang_code', 'product_tags_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('product_tags_translations');
    }
};
