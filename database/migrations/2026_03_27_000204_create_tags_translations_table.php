<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('tags_translations', function (Blueprint $table) {
            $table->string('lang_code', 20);
            $table->foreignUuid('tags_id')->constrained('tags')->cascadeOnDelete();
            $table->string('name', 191)->nullable();
            $table->string('description', 400)->nullable();
            
            $table->primary(['lang_code', 'tags_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('tags_translations');
    }
};
