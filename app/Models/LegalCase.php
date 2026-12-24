<?php

namespace App\Models;

use App\Models\Concerns\HasEnglishTranslations;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class LegalCase extends Model
{
    use HasEnglishTranslations;
    use HasFactory;

    /**
     * Допустимые типы заголовков блока контента.
     *
     * @var array<string, string>
     */
    public const TITLE_TYPES = [
        'h2' => 'H2',
        'h3' => 'H3',
        'paragraph' => 'Без заголовка (параграф)',
    ];

    protected $fillable = [
        'slug',
        'category',
        'title',
        'subtitle',
        'excerpt',
        'case_number',
        'court',
        'decision_date',
        'result_amount',
        'content',
        'results',
        'cta_title',
        'cta_text',
        'disclaimer',
        'is_published',
        'sort_order',
        'category_en',
        'title_en',
        'subtitle_en',
        'excerpt_en',
        'court_en',
        'content_en',
        'results_en',
        'cta_title_en',
        'cta_text_en',
        'disclaimer_en',
    ];

    protected $casts = [
        'content' => 'array',
        'content_en' => 'array',
        'results' => 'array',
        'results_en' => 'array',
        'decision_date' => 'date',
        'result_amount' => 'decimal:2',
        'is_published' => 'boolean',
        'sort_order' => 'integer',
    ];

    public function scopePublished(Builder $query): Builder
    {
        return $query->where('is_published', true);
    }

    public function scopeOrdered(Builder $query): Builder
    {
        return $query->orderBy('sort_order')->orderBy('id');
    }

    /**
     * Блок контента в виде {title, title_type, text}.
     *
     * @return array<int, array{title: ?string, title_type: string, text: string}>
     */
    public function getContentBlocksAttribute(): array
    {
        return collect($this->translatedArray('content') ?? [])
            ->map(fn (array $block): array => [
                'title' => $block['title'] ?? null,
                'title_type' => $block['title_type'] ?? 'paragraph',
                'text' => $block['text'] ?? '',
            ])
            ->all();
    }
}
