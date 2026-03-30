<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('stores_translations', function (Blueprint $table) {
            $table->string('lang_code');
            $table->foreignUuid('stores_id')->constrained('stores')->cascadeOnDelete();
            $table->string('name')->nullable();
            $table->string('description', 400)->nullable();
            $table->longText('content')->nullable();
            $table->string('address')->nullable();
            $table->string('company')->nullable();
            $table->string('cover_image')->nullable();
            
            $table->primary(['lang_code', 'stores_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('stores_translations');
    }
};
