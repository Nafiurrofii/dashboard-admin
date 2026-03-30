<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('global_option_value_translations', function (Blueprint $table) {
            $table->string('lang_code');
            $table->foreignUuid('global_option_value_id')->constrained('global_option_value', 'id')->cascadeOnDelete()->name('global_opt_val_id_foreign');
            $table->string('option_value')->nullable();
            $table->primary(['lang_code', 'global_option_value_id'], 'global_opt_val_trans_primary');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('global_option_value_translations');
    }
};
