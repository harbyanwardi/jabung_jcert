<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ExamLocation extends Model
{
    use \Spatie\Translatable\HasTranslations;
    use \App\Models\Traits\AutoTranslates;

    protected $fillable = [
        'location_name',
        'address',
        'city',
        'province',
        'zip_code',
        'latitude',
        'longitude',
        'contact_person',
        'phone_number',
        'email',
        'map_url',
        'description',
        'sort_order',
        'is_active',
    ];

    public $translatable = ['location_name', 'address', 'description'];

    public function rooms()
    {
        return $this->hasMany(ExamLocationRoom::class);
    }
}
