<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Spatie\Translatable\HasTranslations;
    use \App\Models\Traits\AutoTranslates;

class RegistrationGuide extends Model
{
    use HasTranslations;

    protected $fillable = [
        'step_number',
        'title',
        'description',
        'instructions',
        'sort_order',
        'is_active',
    ];

    protected $casts = [
        'is_active' => 'boolean',
    ];

    public $translatable = ['title', 'description', 'instructions'];

    protected $table = 'registration_guides';
}
