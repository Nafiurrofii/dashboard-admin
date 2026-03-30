<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('order_addresses', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->string('name');
            $table->string('phone', 20)->nullable();
            $table->string('email')->nullable();
            $table->string('country', 120)->nullable();
            $table->string('state', 120)->nullable();
            $table->string('city', 120)->nullable();
            $table->string('address')->nullable();
            $table->foreignUuid('order_id')->constrained('orders')->cascadeOnDelete();
            $table->string('zip_code', 20)->nullable();
            $table->string('type', 60)->default('shipping_address');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('order_addresses');
    }
};
