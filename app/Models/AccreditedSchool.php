<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AccreditedSchool extends Model
{
    use \Spatie\Translatable\HasTranslations;
    use \App\Models\Traits\AutoTranslates;

    protected $fillable = ['name', 'description', 'logo', 'url', 'is_active'];
    public $translatable = ['name', 'description'];
}
