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
        Schema::table('slides', function (Blueprint $table) {
            $table->string('formula_image_url')->nullable();
            $table->string('formula_image_caption')->nullable();
            $table->string('illustration_image_url')->nullable();
            $table->string('illustration_image_caption')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('slides', function (Blueprint $table) {
            $table->dropColumn([
                'formula_image_url',
                'formula_image_caption',
                'illustration_image_url',
                'illustration_image_caption',
            ]);
        });
    }
};
