<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('countries', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->string('name', 120);
            $table->string('nationality', 120)->nullable();
            $table->tinyInteger('order')->default(0);
            $table->string('image')->nullable();
            $table->boolean('is_default')->default(false);
            $table->string('status', 60)->default('published');
            $table->timestamps();
            $table->string('code', 10)->nullable();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('countries');
    }
};
