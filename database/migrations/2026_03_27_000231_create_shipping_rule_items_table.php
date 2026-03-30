<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('shipping_rule_items', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->foreignUuid('shipping_rule_id')->constrained('shipping_rules')->cascadeOnDelete();
            $table->string('country', 120)->nullable();
            $table->string('state', 120)->nullable();
            $table->string('city', 120)->nullable();
            $table->string('zip_code', 20)->nullable();
            $table->decimal('adjustment_price', 15, 2)->default(0.00);
            $table->boolean('is_enabled')->default(true);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('shipping_rule_items');
    }
};
