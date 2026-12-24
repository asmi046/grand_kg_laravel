<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        $columns = [
            'menus' => ['title_en' => 'string:500'],
            'pages' => ['title_en' => 'string', 'description_en' => 'longText'],
            'seo_data' => ['seo_title_en' => 'string', 'seo_description_en' => 'string', 'page_title_en' => 'string'],
            'price_offers' => ['section_title_en' => 'string', 'title_en' => 'string:800', 'description_en' => 'string:1000'],
            'services' => ['title_en' => 'string', 'description_en' => 'string:1000', 'short_description_en' => 'string', 'sections_en' => 'json'],
            'author_sections' => ['title_en' => 'string', 'description_en' => 'text'],
            'author_subsections' => ['title_en' => 'string', 'description_en' => 'text'],
            'companies' => ['region_en' => 'string'],
            'legal_cases' => [
                'category_en' => 'string',
                'title_en' => 'text',
                'subtitle_en' => 'text',
                'excerpt_en' => 'text',
                'court_en' => 'string',
                'content_en' => 'json',
                'results_en' => 'json',
                'cta_title_en' => 'text',
                'cta_text_en' => 'text',
                'disclaimer_en' => 'text',
            ],
            'home_blocks' => ['title_en' => 'string', 'subtitle_en' => 'string', 'content_en' => 'json'],
            'page_blocks' => ['title_en' => 'string', 'subtitle_en' => 'string', 'content_en' => 'json'],
            'contacts' => ['value_en' => 'text'],
        ];

        foreach ($columns as $table => $tableColumns) {
            Schema::table($table, function (Blueprint $blueprint) use ($tableColumns): void {
                foreach ($tableColumns as $name => $definition) {
                    [$type, $length] = array_pad(explode(':', $definition, 2), 2, null);
                    $column = $length === null
                        ? $blueprint->{$type}($name)
                        : $blueprint->{$type}($name, (int) $length);
                    $column->nullable();
                }
            });
        }
    }

    public function down(): void
    {
        $columns = [
            'menus' => ['title_en'],
            'pages' => ['title_en', 'description_en'],
            'seo_data' => ['seo_title_en', 'seo_description_en', 'page_title_en'],
            'price_offers' => ['section_title_en', 'title_en', 'description_en'],
            'services' => ['title_en', 'description_en', 'short_description_en', 'sections_en'],
            'author_sections' => ['title_en', 'description_en'],
            'author_subsections' => ['title_en', 'description_en'],
            'companies' => ['region_en'],
            'legal_cases' => ['category_en', 'title_en', 'subtitle_en', 'excerpt_en', 'court_en', 'content_en', 'results_en', 'cta_title_en', 'cta_text_en', 'disclaimer_en'],
            'home_blocks' => ['title_en', 'subtitle_en', 'content_en'],
            'page_blocks' => ['title_en', 'subtitle_en', 'content_en'],
            'contacts' => ['value_en'],
        ];

        foreach ($columns as $table => $tableColumns) {
            Schema::table($table, function (Blueprint $blueprint) use ($tableColumns): void {
                $blueprint->dropColumn($tableColumns);
            });
        }
    }
};
