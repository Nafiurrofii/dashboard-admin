<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('product_categories', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->string('name');
            $table->foreignUuid('parent_id')->default(0);
            $table->mediumText('description')->nullable();
            $table->string('status', 60)->default('published');
            $table->unsignedInteger('order')->default(0);
            $table->string('image')->nullable();
            $table->boolean('is_featured')->default(false);
            $table->string('icon')->nullable();
            $table->string('icon_image')->nullable();
            $table->timestamps();

            $table->index(['parent_id', 'status', 'created_at'], 'prod_categories_parent_status_created_idx');
            $table->index(['parent_id', 'status'], 'prod_categories_parent_status_idx');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('product_categories');
    }
};
