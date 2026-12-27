<?php

namespace Tests\Feature;

use App\Support\Guides;
use Tests\TestCase;

class SitemapTest extends TestCase
{
    public function test_index_lists_one_sitemap_per_language(): void
    {
        $response = $this->get('/sitemap_index.xml')
            ->assertOk()
            ->assertHeader('Content-Type', 'application/xml; charset=UTF-8')
            ->assertSee('<sitemapindex', false);

        $xml = simplexml_load_string($response->getContent());
        $this->assertCount(count(config('locales.supported')), $xml->sitemap);
        $this->assertSame(route('sitemap.locale', 'en'), (string) $xml->sitemap[0]->loc);
    }

    public function test_legacy_sitemap_url_redirects_to_index(): void
    {
        $this->get('/sitemap.xml')->assertRedirect('/sitemap_index.xml')->assertStatus(301);
    }

    public function test_language_with_content_lists_home_and_tool_pages_with_alternates(): void
    {
        $xml = simplexml_load_string($this->get('/sitemap-pt.xml')->assertOk()->getContent());

        $locations = array_map(fn ($url) => (string) $url->loc, iterator_to_array($xml->url, false));
        $this->assertSame([
            route('home', 'pt'),
            url('/pt/baixar-videos-instagram'),
            url('/pt/baixar-fotos-instagram'),
            url('/pt/baixar-reels-instagram'),
            url('/pt/baixar-stories-instagram'),
            url('/pt/baixar-perfil-instagram'),
            url('/pt/sobre'),
            url('/pt/contato'),
            url('/pt/politica-de-privacidade'),
            url('/pt/termos-de-uso'),
            url('/pt/dmca'),
            url('/pt/guias'),
            ...array_map(fn ($id) => Guides::url($id, 'pt'), Guides::ids()),
        ], $locations);

        $alternates = $xml->url[1]->children('http://www.w3.org/1999/xhtml')->link;
        $hreflangs = array_map(fn ($link) => (string) $link->attributes()['hreflang'], iterator_to_array($alternates, false));
        $expected = array_map(fn ($locale) => config("locales.supported.$locale.2"), config('pages.content_locales'));
        $this->assertSame([...$expected, 'x-default'], $hreflangs);
        $this->assertNotEmpty((string) $xml->url[0]->lastmod);
    }

    public function test_language_without_content_lists_only_its_home_page(): void
    {
        config(['pages.content_locales' => ['en', 'pt']]);

        $xml = simplexml_load_string($this->get('/sitemap-de.xml')->assertOk()->getContent());

        $this->assertCount(1, $xml->url);
        $this->assertSame(route('home', 'de'), (string) $xml->url[0]->loc);
    }

    public function test_unknown_language_sitemap_is_404(): void
    {
        $this->get('/sitemap-xx.xml')->assertNotFound();
    }

    public function test_html_sitemap_links_tool_pages_and_languages(): void
    {
        $this->get('/pt/sitemap')->assertOk()
            ->assertSee('Mapa do site')
            ->assertSee(url('/pt/baixar-reels-instagram'), false)
            ->assertSee(route('home', 'ja'), false)
            ->assertSee(route('sitemap.index'), false);

        $this->get('/pt')->assertSee(route('sitemap.page', 'pt'), false);
    }

    public function test_robots_points_to_sitemap_index(): void
    {
        $this->get('/robots.txt')->assertOk()->assertSee('Sitemap: '.route('sitemap.index'))->assertSee('Disallow: /api/');
    }
}
