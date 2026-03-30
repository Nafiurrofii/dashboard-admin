<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('product_clicks', function (Blueprint $table) {

            $table->uuid('id')->primary();

            $table->foreignUuid('product_id')
                  ->constrained('products')
                  ->cascadeOnDelete();

            $table->string('type');

            $table->string('ip_address', 45)->nullable();

            $table->text('location')->nullable();

            $table->timestamp('created_at')->useCurrent();
            $table->timestamp('deleted_at')->nullable();
        });
    }
    
    public function down(): void
    {
        Schema::dropIfExists('product_clicks');
    }
};
