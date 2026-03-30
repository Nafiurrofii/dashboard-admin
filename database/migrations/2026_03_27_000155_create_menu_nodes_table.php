<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('menu_nodes', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->foreignUuid('menu_id')->constrained('menus')->cascadeOnDelete();
            $table->foreignUuid('parent_id')->default(0)->index();
            $table->foreignUuid('reference_id')->nullable()->index('menu_nodes_ref_id_idx');
            $table->string('reference_type')->nullable()->index('menu_nodes_ref_type_idx');
            $table->string('url')->nullable();
            $table->string('icon_font')->nullable();
            $table->unsignedTinyInteger('position')->default(0);
            $table->string('title')->nullable();
            $table->string('css_class')->nullable();
            $table->string('target', 20)->default('_self');
            $table->boolean('has_child')->default(false);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('menu_nodes');
    }
};
