<?php

namespace App\Http\Controllers;

use App\Support\ToolPages;
use Illuminate\Contracts\View\View;
use Illuminate\Http\Response;

class ToolPageController extends Controller
{
    public function show(string $locale, string $slug): View
    {
        $id = ToolPages::idForSlug($slug, $locale);
        abort_if($id === null, 404);

        return view('tool', ['id' => $id, 'page' => trans("pages.$id")]);
    }

    public function sitemap(): Response
    {
        $locales = array_keys(config('locales.supported'));
        $alt = fn (string $url, string $hl) => '<xhtml:link rel="alternate" hreflang="'.$hl.'" href="'.e($url).'"/>';

        $xml = '<?xml version="1.0" encoding="UTF-8"?>'."\n".'<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9" xmlns:xhtml="http://www.w3.org/1999/xhtml">';
        $homeAlts = collect($locales)->map(fn ($l) => $alt(route('home', $l), config("locales.supported.$l.2")))->implode('');
        foreach ($locales as $l) {
            $xml .= '<url><loc>'.e(route('home', $l)).'</loc>'.$homeAlts.'</url>';
        }
        foreach (ToolPages::ids() as $id) {
            $toolAlts = collect(config('pages.content_locales'))->map(fn ($l) => $alt(ToolPages::url($id, $l), config("locales.supported.$l.2")))->implode('');
            foreach (config('pages.content_locales') as $l) {
                $xml .= '<url><loc>'.e(ToolPages::url($id, $l)).'</loc>'.$toolAlts.'</url>';
            }
        }

        return response($xml.'</urlset>', 200, ['Content-Type' => 'application/xml']);
    }

    public function robots(): Response
    {
        return response("User-agent: *\nAllow: /\nDisallow: /api/\nSitemap: ".url('/sitemap.xml')."\n", 200, ['Content-Type' => 'text/plain']);
    }
}
