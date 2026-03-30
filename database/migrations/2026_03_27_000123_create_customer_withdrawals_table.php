<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('customer_withdrawals', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->foreignUuid('customer_id')->nullable()->constrained('customers')->nullOnDelete();
            $table->decimal('fee', 15, 2)->unsigned()->default(0.00);
            $table->decimal('amount', 15, 2)->unsigned()->default(0.00);
            $table->decimal('current_balance', 15, 2)->unsigned()->default(0.00);
            $table->string('currency', 120)->nullable();
            $table->text('description')->nullable();
            $table->text('bank_info')->nullable();
            $table->string('payment_channel', 60)->nullable();
            $table->foreignUuid('user_id')->default(0);
            $table->string('status', 60)->default('pending');
            $table->text('images')->nullable();
            $table->string('transaction_id', 60)->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('customer_withdrawals');
    }
};
