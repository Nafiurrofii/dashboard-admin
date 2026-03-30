<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('revisions', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->string('revisionable_type', 191);
            $table->foreignUuid('revisionable_id');
            $table->foreignUuid('user_id')->nullable();
            $table->string('key', 120);
            $table->text('old_value')->nullable();
            $table->text('new_value')->nullable();
            $table->timestamps();

            $table->index(['revisionable_id', 'revisionable_type'], 'revisions_rev_id_rev_type_idx');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('revisions');
    }
};
