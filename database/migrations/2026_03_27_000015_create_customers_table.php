<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('customers', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->string('name');
            $table->string('email')->unique()->nullable();
            $table->string('password');
            $table->string('avatar')->nullable();
            $table->date('dob')->nullable();
            $table->string('phone', 20)->nullable();
            $table->rememberToken();
            $table->dateTime('confirmed_at')->nullable();
            $table->string('email_verify_token', 120)->nullable();
            $table->boolean('is_vendor')->default(false);
            $table->dateTime('vendor_verified_at')->nullable();
            $table->string('status', 60)->default('activated');
            $table->string('block_reason', 400)->nullable();
            $table->text('private_notes')->nullable();
            $table->string('stripe_account_id')->nullable();
            $table->boolean('stripe_account_active')->default(false);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('customers');
    }
};
