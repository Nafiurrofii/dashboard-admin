<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('slugs_translations', function (Blueprint $table) {
            $table->string('lang_code', 20);
            $table->foreignUuid('slugs_id')->constrained('slugs')->cascadeOnDelete();
            $table->string('key', 191)->nullable();
            $table->string('prefix', 120)->default('');
            
            $table->primary(['lang_code', 'slugs_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('slugs_translations');
    }
};
