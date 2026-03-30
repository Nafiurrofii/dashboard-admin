<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('cart', function (Blueprint $table) {
            $table->string('identifier', 60);
            $table->string('instance', 60);
            $table->longText('content');
            $table->timestamps();
            $table->primary(['identifier', 'instance']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('cart');
    }
};
