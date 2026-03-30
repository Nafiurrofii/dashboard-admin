<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('ads', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->string('name');
            $table->dateTime('expired_at')->nullable();
            $table->string('location', 120)->nullable();
            $table->string('key', 120)->unique();
            $table->string('image')->nullable();
            $table->string('url')->nullable();
            $table->bigInteger('clicked')->default(0);
            $table->integer('order')->default(0);
            $table->string('status', 60)->default('published');
            $table->timestamps();
            $table->boolean('open_in_new_tab')->default(true);
            $table->string('tablet_image')->nullable();
            $table->string('mobile_image')->nullable();
            $table->string('ads_type')->nullable();
            $table->string('google_adsense_slot_id')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('ads');
    }
};
