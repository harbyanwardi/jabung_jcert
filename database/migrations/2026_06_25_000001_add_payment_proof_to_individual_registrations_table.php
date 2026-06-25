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
        Schema::table('individual_registrations', function (Blueprint $table) {
            // Remove password column (no longer needed - registration without account)
            // We keep it nullable to avoid breaking existing records
            $table->string('password')->nullable()->change();

            // Payment proof upload
            $table->string('payment_proof')->nullable()->after('payment_date');

            // Participant name for payment proof confirmation
            $table->string('payment_proof_name')->nullable()->after('payment_proof');

            // Payment amount display (set by admin or batch)
            $table->string('payment_amount')->nullable()->after('payment_proof_name');

            // Payment verification status
            $table->enum('payment_verification_status', ['not_uploaded', 'uploaded', 'verified', 'rejected'])
                ->default('not_uploaded')
                ->after('payment_amount');

            $table->datetime('payment_proof_uploaded_at')->nullable()->after('payment_verification_status');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('individual_registrations', function (Blueprint $table) {
            $table->dropColumn([
                'payment_proof',
                'payment_proof_name',
                'payment_amount',
                'payment_verification_status',
                'payment_proof_uploaded_at',
            ]);
        });
    }
};
