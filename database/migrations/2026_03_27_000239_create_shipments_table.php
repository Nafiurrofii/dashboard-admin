<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('shipments', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->foreignUuid('order_id')->constrained('orders')->cascadeOnDelete();
            $table->foreignUuid('user_id')->nullable();
            $table->double('weight')->default(0);
            $table->string('shipment_id', 120)->nullable();
            $table->string('rate_id', 120)->nullable();
            $table->string('note', 120)->nullable();
            $table->string('status', 120)->default('pending');
            $table->decimal('cod_amount', 15, 2)->default(0.00);
            $table->string('cod_status', 60)->default('pending');
            $table->string('cross_checking_status', 60)->default('pending');
            $table->decimal('price', 15, 2)->default(0.00);
            $table->foreignUuid('store_id')->nullable();
            $table->string('tracking_id')->nullable();
            $table->string('shipping_company_name')->nullable();
            $table->string('tracking_link')->nullable();
            $table->dateTime('estimate_date_shipped')->nullable();
            $table->dateTime('date_shipped')->nullable();
            $table->timestamp('customer_delivered_confirmed_at')->nullable();
            $table->text('label_url')->nullable();
            $table->mediumText('metadata')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('shipments');
    }
};
