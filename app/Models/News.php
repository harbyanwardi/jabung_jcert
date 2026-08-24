<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class News extends Model
{
    use \Spatie\Translatable\HasTranslations;
    use \App\Models\Traits\AutoTranslates;

    protected $fillable = ['title', 'slug', 'summary', 'content', 'image', 'published_at', 'is_active'];
    public $translatable = ['title', 'summary', 'content'];
}
