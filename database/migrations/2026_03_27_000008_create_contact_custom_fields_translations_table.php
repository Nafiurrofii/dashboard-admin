<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('contact_custom_fields_translations', function (Blueprint $table) {
            $table->foreignUuid('contact_custom_fields_id')->constrained('contact_custom_fields', 'id')->cascadeOnDelete()->name('contact_custom_fields_id_foreign');
            $table->string('lang_code');
            $table->string('name')->nullable();
            $table->string('placeholder')->nullable();
            $table->primary(['lang_code', 'contact_custom_fields_id'], 'contact_custom_fields_trans_primary');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('contact_custom_fields_translations');
    }
};
