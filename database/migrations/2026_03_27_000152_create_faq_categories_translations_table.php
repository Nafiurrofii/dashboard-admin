<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('faq_categories_translations', function (Blueprint $table) {
            $table->string('lang_code', 20);
            $table->foreignUuid('faq_categories_id')->constrained('faq_categories')->cascadeOnDelete()->name('faq_categs_id_foreign');
            $table->string('name', 120)->nullable();
            
            $table->primary(['lang_code', 'faq_categories_id'], 'faq_categs_trans_primary');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('faq_categories_translations');
    }
};
