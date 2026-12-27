<?php

namespace App\Http\Controllers;

use App\Support\Guides;
use App\Support\ToolPages;
use Illuminate\Contracts\View\View;
use Illuminate\Http\Response;
use Illuminate\Support\Carbon;

/**
 * WordPress-style (Yoast / Rank Math) sitemaps: an index pointing to one sitemap per language,
 * each URL with lastmod and hreflang alternates. Humans get an HTML sitemap per language.
 */
class SitemapController extends Controller
{
    public function index(): Response
    {
        $sitemaps = collect(array_keys(config('locales.supported')))->map(fn (string $locale): array => [
            'loc' => route('sitemap.locale', $locale),
            'lastmod' => $this->lastModified($locale),
        ]);

        return $this->xml(view('sitemaps.index', ['sitemaps' => $sitemaps]));
    }

    public function locale(string $locale): Response
    {
        $lastmod = $this->lastModified($locale);
        $homeAlternates = $this->alternates(array_keys(config('locales.supported')), fn (string $l): string => route('home', $l), route('home', config('locales.default')));

        $urls = [[
            'loc' => route('home', $locale),
            'lastmod' => $lastmod,
            'alternates' => $homeAlternates,
        ]];

        // Tool pages are only listed for languages with written content; the rest are noindex.
        if (ToolPages::hasContent($locale)) {
            foreach ([...ToolPages::ids(), ...ToolPages::infoIds()] as $id) {
                $urls[] = [
                    'loc' => ToolPages::url($id, $locale),
                    'lastmod' => $lastmod,
                    'alternates' => $this->alternates(config('pages.content_locales'), fn (string $l): string => ToolPages::url($id, $l), ToolPages::url($id, 'en')),
                ];
            }
        }

        if (Guides::available($locale)) {
            $urls[] = [
                'loc' => Guides::indexUrl($locale),
                'lastmod' => $lastmod,
                'alternates' => $this->alternates(Guides::locales(), Guides::indexUrl(...), Guides::indexUrl('en')),
            ];
            foreach (Guides::ids() as $id) {
                $urls[] = [
                    'loc' => Guides::url($id, $locale),
                    'lastmod' => $lastmod,
                    'alternates' => $this->alternates(Guides::locales(), fn (string $l): string => Guides::url($id, $l), Guides::url($id, 'en')),
                ];
            }
        }

        return $this->xml(view('sitemaps.urlset', ['urls' => $urls]));
    }

    public function page(): View
    {
        return view('sitemap');
    }

    public function robots(): Response
    {
        $body = "User-agent: *\nAllow: /\nDisallow: /api/\n\nSitemap: ".route('sitemap.index')."\n";

        return response($body, 200, ['Content-Type' => 'text/plain; charset=UTF-8']);
    }

    /**
     * @param  list<string>  $locales
     * @param  callable(string): string  $urlFor
     * @return list<array{hreflang: string, href: string}>
     */
    private function alternates(array $locales, callable $urlFor, string $defaultUrl): array
    {
        $alternates = array_map(fn (string $l): array => [
            'hreflang' => config("locales.supported.$l.2"),
            'href' => $urlFor($l),
        ], $locales);
        $alternates[] = ['hreflang' => 'x-default', 'href' => $defaultUrl];

        return $alternates;
    }

    /** Latest change to the files that make up a language's pages. */
    private function lastModified(string $locale): string
    {
        $files = array_merge(
            [lang_path("$locale.json"), lang_path("$locale/pages.php"), lang_path('en/pages.php'), lang_path("$locale/info.php"), lang_path("$locale/guides.php"), config_path('pages.php')],
            glob(resource_path('views/*.blade.php')) ?: [],
            glob(resource_path('views/layouts/*.blade.php')) ?: [],
        );
        $timestamp = max(array_map(fn (string $file): int => is_file($file) ? (int) filemtime($file) : 0, $files));

        return Carbon::createFromTimestamp($timestamp ?: time())->toAtomString();
    }

    private function xml(View $view): Response
    {
        return response($view->render(), 200, [
            'Content-Type' => 'application/xml; charset=UTF-8',
            'X-Robots-Tag' => 'noindex, follow',
            'Cache-Control' => 'public, max-age=3600',
        ]);
    }
}
