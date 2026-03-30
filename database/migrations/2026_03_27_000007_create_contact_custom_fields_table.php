<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('contact_custom_fields', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->string('type');
            $table->boolean('required')->default(false);
            $table->string('name');
            $table->string('placeholder')->nullable();
            $table->integer('order')->default(999);
            $table->string('status')->default('published');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('contact_custom_fields');
    }
};
