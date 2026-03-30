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
        Schema::create('announcements_translations', function (Blueprint $table) {
            $table->string('lang_code');
            $table->foreignUuid('announcements_id')->constrained('announcements')->cascadeOnDelete();
            $table->text('content')->nullable();
            $table->string('action_label', 60)->nullable();
            $table->primary(['lang_code', 'announcements_id']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('announcements_translations');
    }
};
