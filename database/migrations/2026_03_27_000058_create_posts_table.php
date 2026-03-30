<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('posts', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->string('name', 191);
            $table->string('description', 400)->nullable();
            $table->longText('content')->nullable();
            $table->text('summary')->nullable();
            $table->string('status', 60)->default('published')->index();
            $table->foreignUuid('author_id')->nullable()->index();
            $table->string('author_type', 191)->index();
            $table->boolean('is_featured')->default(false);
            $table->string('image', 191)->nullable();
            $table->integer('views')->unsigned()->default(0);
            $table->string('format_type', 30)->nullable();
            $table->string('meta_title', 191)->nullable();
            $table->string('meta_description', 191)->nullable();
            $table->timestamps();
            
            $table->index('created_at');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('posts');
    }
};
