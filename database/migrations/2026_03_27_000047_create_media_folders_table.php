<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('media_folders', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->foreignUuid('user_id')->index();
            $table->string('name')->nullable();
            $table->string('color')->nullable();
            $table->string('slug')->nullable();
            $table->foreignUuid('parent_id')->default(0);
            $table->timestamps();
            $table->softDeletes();

            $table->index(['parent_id', 'user_id', 'created_at']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('media_folders');
    }
};
