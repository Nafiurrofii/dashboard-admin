<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('invoices', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->string('reference_type');
            $table->foreignUuid('reference_id');
            $table->string('code')->unique();
            $table->string('customer_name')->nullable();
            $table->string('company_name')->nullable();
            $table->string('company_logo')->nullable();
            $table->string('customer_email')->nullable();
            $table->string('customer_phone')->nullable();
            $table->string('customer_address')->nullable();
            $table->string('customer_tax_id')->nullable();
            $table->decimal('sub_total', 15, 2)->unsigned();
            $table->decimal('tax_amount', 15, 2)->unsigned()->default(0.00);
            $table->decimal('shipping_amount', 15, 2)->unsigned()->default(0.00);
            $table->decimal('discount_amount', 15, 2)->unsigned()->default(0.00);
            $table->string('shipping_option', 60)->nullable();
            $table->string('shipping_method', 60)->default('default');
            $table->string('coupon_code', 120)->nullable();
            $table->string('discount_description')->nullable();
            $table->decimal('amount', 15, 2)->unsigned();
            $table->text('description')->nullable();
            $table->foreignUuid('payment_id')->nullable()->index();
            $table->string('status')->default('pending')->index();
            $table->timestamp('paid_at')->nullable();
            $table->timestamps();

            $table->index(['reference_type', 'reference_id'], 'invoices_ref_type_ref_id_index');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('invoices');
    }
};
