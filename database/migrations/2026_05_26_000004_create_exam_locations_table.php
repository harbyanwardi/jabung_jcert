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
        Schema::create('exam_locations', function (Blueprint $table) {
            $table->id();
            $table->json('location_name'); // Translatable - e.g., "Universitas Negeri Surabaya"
            $table->json('address'); // Translatable - e.g., "Jl. Unesa Kampus 2"
            $table->string('city')->nullable(); // e.g., "Surabaya"
            $table->string('province')->nullable(); // e.g., "Jawa Timur"
            $table->string('zip_code')->nullable(); // e.g., "60213"
            $table->decimal('latitude', 10, 8)->nullable(); // For map
            $table->decimal('longitude', 11, 8)->nullable(); // For map
            $table->string('contact_person')->nullable(); // e.g., "Dra. Parastuti, M.Pd., M.Ed."
            $table->string('phone_number')->nullable(); // e.g., "+62 812-3035-3457"
            $table->string('email')->nullable();
            $table->text('map_url')->nullable(); // URL from Google Maps
            $table->json('description')->nullable(); // Additional info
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
        Schema::dropIfExists('exam_locations');
    }
};
