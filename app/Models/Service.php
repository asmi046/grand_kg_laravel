<?php

namespace App\Models;

use App\Models\Concerns\HasEnglishTranslations;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Service extends Model
{
    use HasEnglishTranslations;
    use HasFactory;

    public $fillable = [
        'title',
        'slug',
        'description',
        'short_description',
        'icon',
        'image',
        'sections',
        'order',
        'template',
        'title_en',
        'description_en',
        'short_description_en',
        'sections_en',
    ];

    protected $casts = [
        'sections' => 'array',
        'sections_en' => 'array',
    ];
}
