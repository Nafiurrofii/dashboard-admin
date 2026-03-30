<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('order_returns', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->string('code')->unique()->nullable();
            $table->foreignUuid('order_id')->constrained('orders')->cascadeOnDelete()->comment('Order ID');
            $table->foreignUuid('store_id')->nullable()->comment('Store ID');
            $table->foreignUuid('user_id')->comment('Customer ID');
            $table->text('reason')->nullable()->comment('Reason return order');
            $table->string('order_status')->nullable()->comment('Order current status');
            $table->string('return_status')->comment('Return status');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('order_returns');
    }
};
