<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('invoice_items', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->foreignUuid('invoice_id')->constrained('invoices')->cascadeOnDelete();
            $table->string('reference_type');
            $table->foreignUuid('reference_id');
            $table->string('name');
            $table->string('description', 400)->nullable();
            $table->string('image')->nullable();
            $table->unsignedInteger('qty');
            $table->decimal('price', 15, 2)->default(0.00);
            $table->decimal('sub_total', 15, 2)->unsigned();
            $table->decimal('tax_amount', 15, 2)->unsigned()->default(0.00);
            $table->decimal('discount_amount', 15, 2)->unsigned()->default(0.00);
            $table->decimal('amount', 15, 2)->unsigned();
            $table->text('options')->nullable();
            $table->timestamps();

            $table->index(['reference_type', 'reference_id'], 'invoice_items_ref_type_ref_id_index');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('invoice_items');
    }
};
