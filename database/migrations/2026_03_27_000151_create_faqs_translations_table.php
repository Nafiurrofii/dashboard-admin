<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('faqs_translations', function (Blueprint $table) {
            $table->string('lang_code', 20);
            $table->foreignUuid('faqs_id')->constrained('faqs')->cascadeOnDelete();
            $table->text('question')->nullable();
            $table->text('answer')->nullable();
            
            $table->primary(['lang_code', 'faqs_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('faqs_translations');
    }
};
