<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('posts_translations', function (Blueprint $table) {
            $table->string('lang_code', 20);
            $table->foreignUuid('posts_id')->constrained('posts')->cascadeOnDelete();
            $table->string('name', 191)->nullable();
            $table->string('description', 400)->nullable();
            $table->longText('content')->nullable();
            
            $table->primary(['lang_code', 'posts_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('posts_translations');
    }
};
