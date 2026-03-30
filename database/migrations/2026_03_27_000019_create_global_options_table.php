<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('global_options', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->string('name')->comment('Name of options');
            $table->string('option_type')->comment('option type');
            $table->boolean('required')->default(false)->comment('Checked if this option is required');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('global_options');
    }
};
