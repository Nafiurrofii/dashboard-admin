<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('post_tags', function (Blueprint $table) {
            $table->foreignUuid('tag_id')->nullable(); // Depending exactly, may constrained tags table if exists but standard has tags table
            $table->foreignUuid('post_id')->constrained('posts')->cascadeOnDelete();
            
            $table->index(['tag_id']);
            $table->index(['post_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('post_tags');
    }
};
