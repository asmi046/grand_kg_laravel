<?php

namespace App\Http\Controllers;

use App\Models\AuthorSection;
use App\Models\AuthorSubsection;
use App\Models\LegalCase;
use App\Models\Page\Page;
use App\Models\Service;

class SitemapController extends Controller
{
    public function index()
    {
        $paths = ['', '/contacts', '/prices', '/about', '/avtor', '/services', '/cases'];

        foreach (Page::query()->whereNotNull('title_en')->whereNotNull('description_en')->pluck('slug') as $slug) {
            $paths[] = '/page/'.$slug;
        }
        foreach (Service::query()->whereNotNull('title_en')->pluck('slug') as $slug) {
            $paths[] = '/services/'.$slug;
        }
        foreach (LegalCase::published()->whereNotNull('title_en')->whereNotNull('content_en')->pluck('slug') as $slug) {
            $paths[] = '/cases/'.$slug;
        }
        foreach (AuthorSection::query()->whereNotNull('title_en')->whereNotNull('description_en')->pluck('slug') as $slug) {
            $paths[] = '/avtor/'.$slug;
        }
        foreach (AuthorSubsection::query()->whereNotNull('title_en')->whereNotNull('description_en')->pluck('slug') as $slug) {
            $paths[] = '/avtor/'.$slug;
        }

        $escape = fn (string $value): string => htmlspecialchars($value, ENT_XML1 | ENT_QUOTES, 'UTF-8');
        $xml = '<?xml version="1.0" encoding="UTF-8"?>'."\n";
        $xml .= '<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9" xmlns:xhtml="http://www.w3.org/1999/xhtml">'."\n";

        foreach ($paths as $path) {
            $ruUrl = url($path === '' ? '/' : $path);
            $enUrl = url('/en'.$path);
            $xml .= "  <url>\n";
            $xml .= '    <loc>'.$escape($ruUrl).'</loc>'."\n";
            $xml .= '    <xhtml:link rel="alternate" hreflang="ru" href="'.$escape($ruUrl).'" />'."\n";
            $xml .= '    <xhtml:link rel="alternate" hreflang="en" href="'.$escape($enUrl).'" />'."\n";
            $xml .= '    <xhtml:link rel="alternate" hreflang="x-default" href="'.$escape($ruUrl).'" />'."\n";
            $xml .= "  </url>\n";
        }

        $xml .= '</urlset>'."\n";

        return response($xml, 200, ['Content-Type' => 'application/xml; charset=UTF-8']);
    }
}
