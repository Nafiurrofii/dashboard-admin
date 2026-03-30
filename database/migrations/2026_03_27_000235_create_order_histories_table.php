<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('order_histories', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->string('action', 120);
            $table->string('description', 400)->nullable();
            $table->foreignUuid('user_id')->nullable();
            $table->foreignUuid('order_id')->constrained('orders')->cascadeOnDelete();
            $table->text('extras')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('order_histories');
    }
};
