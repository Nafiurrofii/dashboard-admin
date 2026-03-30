<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('specification_attributes_translations', function (Blueprint $table) {
            $table->string('lang_code', 20);
            $table->foreignUuid('specification_attributes_id')->constrained('specification_attributes')->cascadeOnDelete()->name('spec_attrs_id_foreign');
            $table->string('name')->nullable();
            $table->text('options')->nullable();
            $table->string('default_value')->nullable();
            
            $table->primary(['lang_code', 'specification_attributes_id'], 'spec_attrs_trans_primary');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('specification_attributes_translations');
    }
};
