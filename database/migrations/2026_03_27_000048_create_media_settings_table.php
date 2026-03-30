<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('media_settings', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->string('key', 120);
            $table->text('value')->nullable();
            $table->foreignUuid('media_id')->nullable();
            $table->foreignUuid('user_id')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('media_settings');
    }
};
