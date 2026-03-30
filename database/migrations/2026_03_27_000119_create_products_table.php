<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('products', function (Blueprint $table) {
            
            $table->uuid('id')->primary();

            $table->string('name');
            $table->string('slug')->unique();
            $table->text('description')->nullable();
            $table->text('sort_description')->nullable();
            $table->text('faq')->nullable();
            $table->text('sku')->nullable();

            $table->decimal('price', 15, 2);
            $table->decimal('sub_price', 15, 2)->nullable();
            $table->integer('stock')->default(0);

            $table->text('feature_image')->nullable();
            $table->json('gallery')->nullable();

            $table->text('shopee_surabaya')->nullable();
            $table->text('shopee_jakarta')->nullable();
            $table->text('tokopedia')->nullable();
            $table->text('tiktok')->nullable();
            $table->string('whatsapp')->nullable();

            $table->boolean('is_active')->default(true);
            $table->boolean('is_featured')->default(false);
            $table->timestamp('published_at')->nullable();
            
            $table->bigInteger('views')->default(0);
            $table->bigInteger('sold')->default(0);

            $table->foreignUuid('category_id')->nullable()->constrained()->nullOnDelete();

            $table->string('meta_title', 191)->nullable();
            $table->string('meta_description', 191)->nullable();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('products');
    }
};
