<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('product_attribute_sets', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->string('title', 120);
            $table->string('slug', 120)->nullable();
            $table->string('display_layout')->default('swatch_dropdown');
            $table->boolean('is_searchable')->default(true);
            $table->boolean('is_comparable')->default(true);
            $table->boolean('is_use_in_product_listing')->default(false);
            $table->string('status', 60)->default('published');
            $table->unsignedTinyInteger('order')->default(0);
            $table->boolean('use_image_from_product_variation')->default(false);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('product_attribute_sets');
    }
};
