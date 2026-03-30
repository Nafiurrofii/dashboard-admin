<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('options', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->string('name')->comment('Name of options');
            $table->string('option_type')->nullable()->comment('option type');
            $table->foreignUuid('product_id')->default(0);
            $table->integer('order')->default(9999);
            $table->boolean('required')->default(false)->comment('Checked if this option is required');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('options');
    }
};
