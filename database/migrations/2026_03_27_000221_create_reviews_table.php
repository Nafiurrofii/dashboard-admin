<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('reviews', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->foreignUuid('customer_id')->nullable(); // Depending on exact customer table link or optional
            $table->string('customer_name')->nullable();
            $table->string('customer_email')->nullable();
            $table->foreignUuid('product_id')->constrained('products')->cascadeOnDelete();
            $table->double('star');
            $table->text('comment');
            $table->string('status', 60)->default('published');
            $table->text('images')->nullable();
            $table->timestamps();

            $table->unique(['product_id', 'customer_id']);
            $table->index(['product_id', 'customer_id', 'status', 'created_at'], 'reviews_prod_cust_status_created_idx');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('reviews');
    }
};
