<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('pages_translations', function (Blueprint $table) {
            $table->string('lang_code', 20);
            $table->foreignUuid('pages_id')->constrained('pages')->cascadeOnDelete();
            $table->string('name', 191)->nullable();
            $table->string('description', 400)->nullable();
            $table->longText('content')->nullable();
            
            $table->primary(['lang_code', 'pages_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('pages_translations');
    }
};
