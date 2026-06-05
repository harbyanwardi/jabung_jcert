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
        Schema::create('exam_question_forms', function (Blueprint $table) {
            $table->id();
            $table->json('type_name'); // Translatable name (e.g., Listening, Writing)
            $table->string('japanese_name'); // e.g., 聴解, 文字・語彙・文法
            $table->json('description'); // Translatable description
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
        Schema::dropIfExists('exam_question_forms');
    }
};
