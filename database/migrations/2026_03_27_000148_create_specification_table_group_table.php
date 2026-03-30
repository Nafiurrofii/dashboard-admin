<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('specification_table_group', function (Blueprint $table) {
            $table->foreignUuid('table_id')->constrained('specification_tables')->cascadeOnDelete();
            $table->foreignUuid('group_id')->constrained('specification_groups')->cascadeOnDelete();
            $table->tinyInteger('order')->default(0);
            
            $table->primary(['table_id', 'group_id'], 'spec_table_group_primary');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('specification_table_group');
    }
};
