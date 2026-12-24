<?php

namespace App\Models;

use App\Models\Concerns\HasEnglishTranslations;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

/**
 * Контентный блок страницы.
 * Выводится в шаблоне по паре «страница — ключ» (например: about + intro).
 *
 * @property string $page
 * @property string $key
 * @property string $title
 * @property string|null $subtitle
 * @property array<string, mixed>|null $content
 * @property string|null $image
 * @property string|null $image2
 * @property bool $is_active
 */
class PageBlock extends Model
{
    use HasEnglishTranslations;
    use HasFactory;

    public const string PAGE_ABOUT = 'about';

    public const string KEY_INTRO = 'intro';

    /**
     * @var array<string, list<string>>
     */
    public const array PAGES = [
        self::PAGE_ABOUT => [
            self::KEY_INTRO,
        ],
    ];

    protected $fillable = [
        'page',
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
     * @param  Builder<PageBlock>  $query
     * @return Builder<PageBlock>
     */
    public function scopeActive(Builder $query): Builder
    {
        return $query->where('is_active', true);
    }

    /**
     * @param  Builder<PageBlock>  $query
     * @return Builder<PageBlock>
     */
    public function scopeForPage(Builder $query, string $page): Builder
    {
        return $query->where('page', $page);
    }
}
