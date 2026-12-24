<?php

namespace App\Models;

use App\Models\Concerns\HasEnglishTranslations;
use Illuminate\Database\Eloquent\Model;

class PriceOffer extends Model
{
    use HasEnglishTranslations;

    protected $fillable = [
        'section_title',
        'title',
        'description',
        'price',
        'section_title_en',
        'title_en',
        'description_en',
    ];
}
