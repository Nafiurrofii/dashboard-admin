<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('specification_attributes', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->foreignUuid('group_id');
            $table->string('name');
            $table->string('type', 20);
            $table->text('options')->nullable();
            $table->string('default_value')->nullable();
            $table->string('author_type')->nullable();
            $table->foreignUuid('author_id')->nullable();
            $table->timestamps();

            $table->index(['author_type', 'author_id'], 'spec_attrs_auth_type_auth_id_idx');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('specification_attributes');
    }
};
