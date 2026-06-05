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
        Schema::create('individual_registrations', function (Blueprint $table) {
            $table->id();
            
            // Identity Information
            $table->string('identity_number')->unique(); // KTP/Passport number
            $table->enum('identity_type', ['ktp', 'passport', 'sim'])->default('ktp'); // Identity document type
            $table->string('full_name'); // Full name
            $table->string('email')->unique(); // Email
            $table->string('password'); // Hashed password
            
            // Personal Information
            $table->string('phone_number')->nullable();
            $table->date('date_of_birth')->nullable();
            $table->enum('gender', ['male', 'female', 'other'])->nullable();
            $table->string('nationality')->default('Indonesian');
            
            // Address Information
            $table->string('province')->nullable();
            $table->string('city')->nullable();
            $table->text('address')->nullable();
            
            // Registration Details
            $table->foreignId('registration_batch_id')->nullable()->constrained('registration_batches')->nullOnDelete();
            $table->foreignId('exam_location_id')->nullable()->constrained('exam_locations')->nullOnDelete();
            $table->date('exam_date')->nullable();
            
            // Status
            $table->enum('status', ['pending', 'confirmed', 'cancelled', 'completed'])->default('pending');
            $table->enum('payment_status', ['pending', 'completed', 'failed'])->default('pending');
            $table->datetime('payment_date')->nullable();
            $table->datetime('ticket_generated_at')->nullable();
            
            // Additional Notes
            $table->text('notes')->nullable();
            
            $table->timestamps();
            
            // Indexes
            $table->index(['identity_number']);
            $table->index(['email']);
            $table->index(['registration_batch_id']);
            $table->index(['exam_location_id']);
            $table->index(['status']);
            $table->index(['payment_status']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('individual_registrations');
    }
};
