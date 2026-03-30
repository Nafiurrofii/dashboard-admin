<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('currencies', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->string('title');
            $table->string('symbol', 10);
            $table->boolean('is_prefix_symbol')->default(false);
            $table->unsignedTinyInteger('decimals')->default(0);
            $table->unsignedInteger('order')->default(0);
            $table->boolean('is_default')->default(false);
            $table->double('exchange_rate')->default(1);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('currencies');
    }
};
