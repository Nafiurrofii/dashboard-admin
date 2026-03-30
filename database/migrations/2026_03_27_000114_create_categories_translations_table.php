<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('categories_translations', function (Blueprint $table) {
            $table->string('lang_code', 20);
            $table->foreignUuid('categories_id')->constrained('categories')->cascadeOnDelete();
            $table->string('name')->nullable();
            $table->string('description', 400)->nullable();
            $table->primary(['lang_code', 'categories_id']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('categories_translations');
    }
};
