<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('brands_translations', function (Blueprint $table) {
            $table->string('lang_code');
            $table->foreignUuid('brands_id')->constrained('brands')->cascadeOnDelete();
            $table->string('name')->nullable();
            $table->mediumText('description')->nullable();
            $table->primary(['lang_code', 'brands_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('brands_translations');
    }
};
