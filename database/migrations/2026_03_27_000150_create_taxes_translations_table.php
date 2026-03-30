<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('taxes_translations', function (Blueprint $table) {
            $table->string('lang_code');
            $table->foreignUuid('taxes_id')->constrained('taxes')->cascadeOnDelete();
            $table->string('title')->nullable();
            
            $table->primary(['lang_code', 'taxes_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('taxes_translations');
    }
};
