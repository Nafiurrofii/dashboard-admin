<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('galleries_translations', function (Blueprint $table) {
            $table->string('lang_code', 20);
            $table->foreignUuid('galleries_id')->constrained('galleries')->cascadeOnDelete();
            $table->string('name')->nullable();
            $table->longText('description')->nullable();
            
            $table->primary(['lang_code', 'galleries_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('galleries_translations');
    }
};
