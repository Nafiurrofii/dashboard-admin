<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('shipping_rules', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->string('name', 120);
            $table->foreignUuid('shipping_id')->constrained('shipping')->cascadeOnDelete();
            $table->string('type', 24)->default('based_on_price');
            $table->decimal('from', 15, 2)->default(0.00);
            $table->decimal('to', 15, 2)->default(0.00);
            $table->decimal('price', 15, 2)->default(0.00);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('shipping_rules');
    }
};
