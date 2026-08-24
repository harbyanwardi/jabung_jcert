<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ExamLocationRoom extends Model
{
    use \Spatie\Translatable\HasTranslations;
    use \App\Models\Traits\AutoTranslates;

    protected $fillable = [
        'exam_location_id',
        'room_name',
        'max_participants',
        'sort_order',
        'is_active',
    ];

    public $translatable = ['room_name'];

    public function examLocation()
    {
        return $this->belongsTo(ExamLocation::class);
    }
}
