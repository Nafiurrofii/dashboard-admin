<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('option_value_translations', function (Blueprint $table) {
            $table->string('lang_code');
            $table->foreignUuid('option_value_id')->constrained('option_value')->cascadeOnDelete();
            $table->string('option_value')->nullable();
            $table->primary(['lang_code', 'option_value_id'], 'option_val_trans_primary');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('option_value_translations');
    }
};
