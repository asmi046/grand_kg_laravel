<?php

namespace App\Models;

use App\Models\Concerns\HasEnglishTranslations;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

/**
 * Контентный блок главной страницы.
 * Выводится в шаблоне по уникальному ключу (hero, advantages, about, cta).
 *
 * @property string $key
 * @property string $title
 * @property string|null $subtitle
 * @property array<string, mixed>|null $content
 * @property string|null $image
 * @property string|null $image2
 * @property bool $is_active
 */
class HomeBlock extends Model
{
    use HasEnglishTranslations;
    use HasFactory;

    public const string KEY_HERO = 'hero';

    public const string KEY_ADVANTAGES = 'advantages';

    public const string KEY_ABOUT = 'about';

    public const string KEY_CTA = 'cta';

    /**
     * @var list<string>
     */
    public const array KEYS = [
        self::KEY_HERO,
        self::KEY_ADVANTAGES,
        self::KEY_ABOUT,
        self::KEY_CTA,
    ];

    protected $fillable = [
        'key',
        'title',
        'subtitle',
        'content',
        'image',
        'image2',
        'is_active',
        'title_en',
        'subtitle_en',
        'content_en',
    ];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'content' => 'array',
            'content_en' => 'array',
            'is_active' => 'boolean',
        ];
    }

    /**
     * @param  Builder<HomeBlock>  $query
     * @return Builder<HomeBlock>
     */
    public function scopeActive(Builder $query): Builder
    {
        return $query->where('is_active', true);
    }
}
