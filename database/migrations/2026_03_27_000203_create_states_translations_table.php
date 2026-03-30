<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('states_translations', function (Blueprint $table) {
            $table->string('lang_code', 20);
            $table->foreignUuid('states_id')->constrained('states')->cascadeOnDelete();
            $table->string('name', 120)->nullable();
            $table->string('slug', 120)->nullable();
            $table->string('abbreviation', 10)->nullable();
            
            $table->primary(['lang_code', 'states_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('states_translations');
    }
};
