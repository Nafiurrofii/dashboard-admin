<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('gallery_meta_translations', function (Blueprint $table) {
            $table->string('lang_code', 20);
            $table->foreignUuid('gallery_meta_id')->constrained('gallery_meta')->cascadeOnDelete();
            $table->text('images')->nullable();
            
            $table->primary(['lang_code', 'gallery_meta_id'], 'gallery_meta_trans_primary');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('gallery_meta_translations');
    }
};
