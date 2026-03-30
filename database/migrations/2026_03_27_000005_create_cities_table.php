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
        Schema::create('cities', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->string('name', 120);
            $table->string('slug', 120)->unique()->nullable();
            $table->foreignUuid('state_id')->nullable();
            $table->foreignUuid('country_id')->nullable();
            $table->string('record_id', 40)->nullable();
            $table->tinyInteger('order')->default(0);
            $table->string('image')->nullable();
            $table->boolean('is_default')->default(false);
            $table->string('status', 60)->default('published');
            $table->timestamps();
            $table->string('zip_code', 20)->nullable();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('cities');
    }
};
