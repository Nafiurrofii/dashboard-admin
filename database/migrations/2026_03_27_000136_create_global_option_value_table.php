<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('global_option_value', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->foreignUuid('option_id')->constrained('global_options')->cascadeOnDelete()->comment('option id');
            $table->tinyText('option_value')->nullable()->comment('option value');
            $table->double('affect_price')->nullable()->comment('value of price of this option affect');
            $table->integer('order')->default(9999);
            $table->tinyInteger('affect_type')->default(0)->comment('0. fixed 1. percent');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('global_option_value');
    }
};
