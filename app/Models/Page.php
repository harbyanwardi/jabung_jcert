<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Page extends Model
{
    use \Spatie\Translatable\HasTranslations;
    use \App\Models\Traits\AutoTranslates;

    protected $fillable = ['title', 'slug', 'content', 'is_active'];
    public $translatable = ['title', 'content'];
}
