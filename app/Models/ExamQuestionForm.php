<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ExamQuestionForm extends Model
{
    use \Spatie\Translatable\HasTranslations;
    use \App\Models\Traits\AutoTranslates;

    protected $fillable = ['type_name', 'japanese_name', 'description', 'sort_order', 'is_active'];
    public $translatable = ['type_name', 'description'];
}
