<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('products_translations', function (Blueprint $table) {
            $table->string('lang_code');
            $table->foreignUuid('products_id')->constrained('products')->cascadeOnDelete();
            $table->string('name')->nullable();
            $table->text('description')->nullable();
            $table->text('content')->nullable();
            $table->primary(['lang_code', 'products_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('products_translations');
    }
};
