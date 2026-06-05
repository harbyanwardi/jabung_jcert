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
        Schema::create('registration_batches', function (Blueprint $table) {
            $table->id();
            $table->json('batch_name');
            $table->unsignedSmallInteger('batch_number')->unique();
            $table->json('description')->nullable();
            $table->date('registration_start_date');
            $table->date('registration_end_date');
            $table->date('exam_date');
            $table->unsignedInteger('max_participants')->default(1000);
            $table->unsignedInteger('current_participants')->default(0);
            $table->decimal('fee_amount', 10, 2)->nullable();
            $table->json('requirements')->nullable();
            $table->json('document_checklist')->nullable();
            $table->unsignedSmallInteger('sort_order')->default(0);
            $table->boolean('is_active')->default(true);
            $table->timestamps();

            $table->index(['batch_number'], 'idx_batch_number');

            $table->index(
                ['registration_start_date', 'registration_end_date'],
                'idx_reg_dates'
            );

            $table->index(
                ['sort_order', 'is_active'],
                'idx_sort_active'
            );
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('registration_batches');
    }
};
