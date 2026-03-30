<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('simple_slider_items', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->foreignUuid('simple_slider_id')->constrained('simple_sliders')->cascadeOnDelete();
            $table->string('title', 191)->nullable();
            $table->string('image', 191);
            $table->string('link', 191)->nullable();
            $table->text('description')->nullable();
            $table->unsignedInteger('order')->default(0);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('simple_slider_items');
    }
};
