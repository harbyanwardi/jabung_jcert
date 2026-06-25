<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class IndividualRegistration extends Model
{
    use Notifiable;

    protected $fillable = [
        'identity_number',
        'identity_type',
        'full_name',
        'email',
        'password',
        'phone_number',
        'date_of_birth',
        'gender',
        'nationality',
        'province',
        'city',
        'address',
        'registration_batch_id',
        'status',
        'payment_status',
        'payment_date',
        'payment_proof',
        'payment_proof_name',
        'payment_amount',
        'payment_verification_status',
        'payment_proof_uploaded_at',
        'ticket_generated_at',
        'exam_location_id',
        'exam_date',
        'notes',
    ];

    protected $casts = [
        'date_of_birth' => 'date',
        'payment_date' => 'datetime',
        'ticket_generated_at' => 'datetime',
        'payment_proof_uploaded_at' => 'datetime',
    ];

    protected $hidden = [
        'password',
    ];

    protected $table = 'individual_registrations';

    /**
     * Relationship: Belongs to a registration batch
     */
    public function batch()
    {
        return $this->belongsTo(RegistrationBatch::class, 'registration_batch_id');
    }

    /**
     * Relationship: Belongs to an exam location
     */
    public function location()
    {
        return $this->belongsTo(ExamLocation::class, 'exam_location_id');
    }

    /**
     * Check if registration is pending
     */
    public function isPending()
    {
        return $this->status === 'pending';
    }

    /**
     * Check if payment is completed
     */
    public function isPaymentComplete()
    {
        return $this->payment_status === 'completed';
    }

    /**
     * Check if ticket has been generated
     */
    public function hasTicket()
    {
        return $this->ticket_generated_at !== null;
    }
}
