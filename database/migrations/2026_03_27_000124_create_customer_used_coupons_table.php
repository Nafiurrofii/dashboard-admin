<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('customer_used_coupons', function (Blueprint $table) {
            $table->foreignUuid('discount_id');
            $table->foreignUuid('customer_id')->constrained('customers')->cascadeOnDelete();
            $table->primary(['discount_id', 'customer_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('customer_used_coupons');
    }
};
