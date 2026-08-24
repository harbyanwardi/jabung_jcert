<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Spatie\Translatable\HasTranslations;
    use \App\Models\Traits\AutoTranslates;

class RegistrationBatch extends Model
{
    use HasTranslations;

    protected $fillable = [
        'batch_name',
        'batch_number',
        'description',
        'registration_start_date',
        'registration_end_date',
        'exam_date',
        'max_participants',
        'current_participants',
        'fee_amount',
        'requirements',
        'document_checklist',
        'sort_order',
        'is_active',
    ];

    protected $casts = [
        'registration_start_date' => 'date',
        'registration_end_date' => 'date',
        'exam_date' => 'date',
        'fee_amount' => 'decimal:2',
        'current_participants' => 'integer',
        'max_participants' => 'integer',
        'is_active' => 'boolean',
    ];

    public $translatable = ['batch_name', 'description', 'requirements', 'document_checklist'];

    protected $table = 'registration_batches';
}
