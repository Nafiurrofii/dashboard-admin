<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('vendor_info', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->foreignUuid('customer_id')->default(0)->constrained('customers')->cascadeOnDelete();
            $table->decimal('balance', 15, 2)->default(0.00);
            $table->decimal('total_fee', 15, 2)->default(0.00);
            $table->decimal('total_revenue', 15, 2)->default(0.00);
            $table->string('signature', 191)->nullable();
            $table->text('bank_info')->nullable();
            $table->string('payout_payment_method', 120)->default('bank_transfer');
            $table->text('tax_info')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('vendor_info');
    }
};
