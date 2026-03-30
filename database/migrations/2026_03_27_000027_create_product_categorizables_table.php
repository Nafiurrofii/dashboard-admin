<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('product_categorizables', function (Blueprint $table) {
            $table->foreignUuid('category_id')->index();
            $table->foreignUuid('reference_id')->index();
            $table->string('reference_type', 120)->index();
            
            $table->primary(['category_id', 'reference_id', 'reference_type'], 'prod_categorizables_primary');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('product_categorizables');
    }
};
