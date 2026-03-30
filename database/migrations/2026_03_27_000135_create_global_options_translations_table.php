<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('global_options_translations', function (Blueprint $table) {
            $table->string('lang_code');
            $table->foreignUuid('global_options_id')->constrained('global_options')->cascadeOnDelete();
            $table->string('name')->nullable();
            $table->primary(['lang_code', 'global_options_id'], 'global_options_trans_primary');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('global_options_translations');
    }
};
