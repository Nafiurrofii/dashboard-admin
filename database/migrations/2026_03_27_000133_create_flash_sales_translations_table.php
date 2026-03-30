<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('flash_sales_translations', function (Blueprint $table) {
            $table->string('lang_code');
            $table->foreignUuid('flash_sales_id')->constrained('flash_sales')->cascadeOnDelete();
            $table->string('name')->nullable();
            $table->primary(['lang_code', 'flash_sales_id'], 'flash_sales_trans_primary');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('flash_sales_translations');
    }
};
