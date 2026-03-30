<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('language_meta', function (Blueprint $table) {
            $table->uuid('lang_meta_id')->primary();
            $table->string('lang_meta_code', 20)->nullable()->index('meta_code_idx');
            $table->string('lang_meta_origin', 32)->index('meta_origin_idx');
            $table->foreignUuid('reference_id')->index();
            $table->string('reference_type', 120)->index('meta_ref_type_idx');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('language_meta');
    }
};
