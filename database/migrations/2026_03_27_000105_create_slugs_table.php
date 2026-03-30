<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('slugs', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->string('key', 191)->index();
            $table->foreignUuid('reference_id')->index();
            $table->string('reference_type', 191);
            $table->string('prefix', 120)->default('')->index();
            $table->timestamps();

            $table->index(['reference_id', 'reference_type'], 'slugs_ref_id_ref_type_idx');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('slugs');
    }
};
