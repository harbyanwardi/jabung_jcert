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
        Schema::create('exam_location_rooms', function (Blueprint $table) {
            $table->id();
            $table->foreignId('exam_location_id')->constrained('exam_locations')->cascadeOnDelete();
            $table->json('room_name'); // Translatable - e.g., "Laboratorium Bahasa T1"
            $table->integer('max_participants'); // Max participants allowed in room
            $table->integer('sort_order')->default(0);
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('exam_location_rooms');
    }
};
