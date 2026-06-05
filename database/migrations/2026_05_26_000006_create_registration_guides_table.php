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
        Schema::create('registration_guides', function (Blueprint $table) {
            $table->id();
            $table->unsignedTinyInteger('step_number')->unique(); // 1-5 for 5 steps
            $table->json('title'); // Translatable
            $table->json('description'); // Translatable
            $table->json('instructions'); // Translatable - detailed instructions
            $table->unsignedSmallInteger('sort_order')->default(0); // Display order
            $table->boolean('is_active')->default(true); // Active/inactive toggle
            $table->timestamps();

            $table->index(['sort_order', 'is_active']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('registration_guides');
    }
};
