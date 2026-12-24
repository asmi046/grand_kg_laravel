<?php

namespace App\Models;

use App\Models\Concerns\HasEnglishTranslations;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class SeoData extends Model
{
    use HasEnglishTranslations;
    use HasFactory;

    public $fillable = [
        'url',
        'img',
        'seo_title',
        'seo_description',
        'page_title',
        'seo_title_en',
        'seo_description_en',
        'page_title_en',
    ];

    /**
     * Получить родительскую модель seoable.
     */
    public function seoable()
    {
        return $this->morphTo();
    }
}
