<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ExamLevel extends Model
{
    use \Spatie\Translatable\HasTranslations;
    use \App\Models\Traits\AutoTranslates;

    protected $fillable = ['level_code', 'qualification_standard', 'jlpt_equivalent', 'sort_order', 'is_active'];
    public $translatable = ['qualification_standard'];

    public function sections()
    {
        return $this->hasMany(ExamSection::class);
    }
}
