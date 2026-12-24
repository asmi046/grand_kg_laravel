<?php

namespace App\Services;

use App\Models\SeoData;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class SeoServices
{
    public $seo_data;

    public $og_img;

    public $is_404;

    public bool $noindex = false;

    private string $basePath;

    public function __construct(?string $ogImg = null)
    {
        $this->is_404 = (bool) request()->attributes->get('is_404', false);
        $this->basePath = $this->resolveBasePath();
        $this->seo_data = $this->get_data_by_url();
        $this->og_img = $ogImg ?: asset('img/og-grand-kg.webp');
        $this->noindex = app()->getLocale() === 'en' && ! (bool) request()->attributes->get('translation_complete', true);
    }

    public function __toString(): string
    {
        $isEnglish = app()->getLocale() === 'en';
        $titleKey = $isEnglish ? 'seo_title_en' : 'seo_title';
        $descriptionKey = $isEnglish ? 'seo_description_en' : 'seo_description';
        $fallbackTitle = config($isEnglish ? 'asmiseo.default_seo_title_en' : 'asmiseo.default_seo_title');
        $fallbackDescription = config($isEnglish ? 'asmiseo.default_seo_description_en' : 'asmiseo.default_seo_description');
        $titlePostfix = config($isEnglish ? 'asmiseo.title_postfix_en' : 'asmiseo.title_postfix');

        $seoTitle = $this->seo_data[$titleKey] ?? $fallbackTitle;
        $seoDescription = $this->seo_data[$descriptionKey] ?? $fallbackDescription;

        if (config('asmiseo.concat_title_postfix') && $titlePostfix && ! Str::contains($seoTitle, (string) $titlePostfix)) {
            $seoTitle .= ' - '.$titlePostfix;
        }

        if ($this->is_404) {
            $seoTitle = config($isEnglish ? 'asmiseo.seo_title_404_en' : 'asmiseo.seo_title_404');
            $seoDescription = config($isEnglish ? 'asmiseo.seo_description_404_en' : 'asmiseo.seo_description_404');
        }

        if (! empty($this->seo_data['img'])) {
            $this->og_img = Storage::url($this->seo_data['img']);
        }

        $escape = fn (mixed $value): string => htmlspecialchars((string) $value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
        $origin = rtrim((string) config('app.url'), '/');
        $ruUrl = $this->basePath === '' ? $origin : $origin.'/'.$this->basePath;
        $enUrl = $this->basePath === '' ? $origin.'/en' : $origin.'/en/'.$this->basePath;
        $currentUrl = $isEnglish ? $enUrl : $ruUrl;

        $result = '<title>'.$escape($seoTitle).'</title>'."\n\r";
        $result .= '<meta name="description" content="'.$escape($seoDescription).'">'."\n\r";
        if ($this->is_404 || $this->noindex) {
            $result .= '<meta name="robots" content="noindex, follow" />'."\n\r";
        }
        $result .= '<link rel="canonical" href="'.$escape($currentUrl).'" />'."\n\r";
        $result .= '<link rel="alternate" hreflang="ru" href="'.$escape($ruUrl).'" />'."\n\r";
        $result .= '<link rel="alternate" hreflang="en" href="'.$escape($enUrl).'" />'."\n\r";
        $result .= '<link rel="alternate" hreflang="x-default" href="'.$escape($ruUrl).'" />'."\n\r";
        $result .= '<meta property="og:locale" content="'.($isEnglish ? 'en_US' : 'ru_RU').'" />'."\n\r";
        $result .= '<meta property="og:locale:alternate" content="'.($isEnglish ? 'ru_RU' : 'en_US').'" />'."\n\r";
        $result .= '<meta property="og:type" content="website" />'."\n\r";
        $result .= '<meta property="og:title" content="'.$escape($seoTitle).'" />'."\n\r";
        $result .= '<meta property="og:description" content="'.$escape($seoDescription).'" />'."\n\r";
        $result .= '<meta property="og:url" content="'.$escape($currentUrl).'" />'."\n\r";
        $result .= '<meta property="og:site_name" content="'.$escape($titlePostfix).'" />'."\n\r";
        $result .= '<meta property="og:image" content="'.$escape($this->og_img).'" />'."\n\r";
        $result .= '<meta property="og:image:type" content="image/webp" />'."\n\r";
        $result .= '<meta name="twitter:card" content="summary_large_image" />'."\n\r";

        return $result;
    }

    public function get_data_by_url(): ?array
    {
        if ($this->is_404) {
            return null;
        }

        $lookupUrl = $this->basePath === '' ? '/' : $this->basePath;

        return cache()->rememberForever('seo_i18n_'.md5($lookupUrl), function () use ($lookupUrl): ?array {
            return SeoData::query()
                ->where('url', $lookupUrl)
                ->first([
                    'seo_title',
                    'seo_description',
                    'seo_title_en',
                    'seo_description_en',
                    'img',
                ])
                ?->toArray();
        });
    }

    private function resolveBasePath(): string
    {
        $path = trim(request()->path(), '/');

        if ($path === 'en') {
            return '';
        }

        if (str_starts_with($path, 'en/')) {
            return substr($path, 3);
        }

        return $path;
    }
}
