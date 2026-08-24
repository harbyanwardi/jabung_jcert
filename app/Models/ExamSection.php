<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ExamSection extends Model
{
    use \Spatie\Translatable\HasTranslations;
    use \App\Models\Traits\AutoTranslates;

    protected $fillable = ['exam_level_id', 'section_name', 'duration_minutes', 'sort_order', 'is_active'];
    public $translatable = ['section_name'];

    public function examLevel()
    {
        return $this->belongsTo(ExamLevel::class);
    }
}
