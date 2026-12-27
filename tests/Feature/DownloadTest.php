<?php

namespace Tests\Feature;

use App\Support\ToolPages;
use Illuminate\Support\Facades\Http;
use PHPUnit\Framework\Attributes\DataProvider;
use Tests\TestCase;

class DownloadTest extends TestCase
{
    public function test_home_loads(): void
    {
        $this->get('/pt')->assertOk()->assertSee('SnapInsta');
    }

    public function test_extract_with_fake_instagram(): void
    {
        Http::fake([
            'api.downloadgram.org/*' => Http::response('', 500),
            'www.instagram.com/*' => Http::response('{"video_url":"https:\/\/a.cdninstagram.com\/v.mp4"}'),
        ]);
        $this->getJson('/api/extract?url=https://www.instagram.com/reel/Cabc123XYZ/')
            ->assertOk()->assertJsonPath('items.0.type', 'video');
    }

    public function test_extract_rejects_bad_url(): void
    {
        $this->getJson('/api/extract?url=https://example.com/x')->assertStatus(400);
    }

    public function test_extract_reports_no_media_when_every_provider_fails(): void
    {
        Http::fake(['api.downloadgram.org/*' => Http::response('', 500), 'www.instagram.com/*' => Http::response('', 404)]);
        $this->getJson('/api/extract?url=https://www.instagram.com/p/Cabc123XYZ/')->assertStatus(422);
    }

    public function test_extract_uses_downloadgram_first(): void
    {
        $token = fn (string $file, string $url): string => 'https://cdn.downloadgram.org/?token=x.'.rtrim(strtr(base64_encode(json_encode(['filename' => $file, 'url' => $url])), '+/', '-_'), '=').'.sig';
        $html = '<video poster="'.$token('a.jpg', 'https://scontent.cdninstagram.com/a.jpg').'"><source src="'.$token('v.mp4', 'https://scontent.cdninstagram.com/v.mp4').'"></video>'
            .'<a download="" href="'.$token('v.mp4', 'https://scontent.cdninstagram.com/v.mp4').'">DOWNLOAD</a>'
            .'<a download="" href="'.$token('evil.jpg', 'https://evil.example/x.jpg').'">DOWNLOAD</a>';
        $script = "document['getElementById']('downloadhere')['innerHTML']='".str_replace(['"', ' '], ['\\x22', '\\x20'], $html)."';";
        Http::fake(['api.downloadgram.org/*' => Http::response($script)]);

        $this->getJson('/api/extract?url=https://www.instagram.com/reel/Cabc123XYZ/')
            ->assertOk()
            ->assertJsonPath('items', [['type' => 'video', 'url' => 'https://scontent.cdninstagram.com/v.mp4']])
            ->assertJsonPath('thumb', 'https://scontent.cdninstagram.com/a.jpg');

        Http::assertSent(fn ($request) => $request->url() === 'https://api.downloadgram.org/media' && $request['url'] === 'https://www.instagram.com/p/Cabc123XYZ/');
        Http::assertNotSent(fn ($request) => str_contains($request->url(), 'www.instagram.com'));
    }

    public function test_dl_blocks_non_cdn(): void
    {
        $this->getJson('/api/dl?url=http://127.0.0.1/')->assertStatus(400);
    }

    public function test_root_redirects_by_accept_language(): void
    {
        $this->get('/', ['Accept-Language' => 'ja,en;q=0.5'])->assertRedirect('/ja');
        $this->get('/', ['Accept-Language' => 'zh-TW'])->assertRedirect('/zh-tw');
        $this->get('/', ['Accept-Language' => 'xx'])->assertRedirect('/en');
    }

    public function test_all_locales_render_and_rtl(): void
    {
        foreach (array_keys(config('locales.supported')) as $l) {
            $this->get("/$l")->assertOk()->assertSee('hreflang', false);
        }
        $this->get('/ar')->assertSee('dir="rtl"', false);
        $this->get('/xx')->assertNotFound();
    }

    public function test_error_is_translated(): void
    {
        $this->getJson('/api/extract?lang=de&url=https://example.com/x')
            ->assertStatus(400)->assertJsonPath('error', 'Ungültige URL. Fügen Sie den Link eines öffentlichen Instagram-Beitrags, Reels oder Videos ein.');
    }

    public function test_translation_files_are_complete(): void
    {
        $base = array_keys(json_decode(file_get_contents(lang_path('en.json')), true));
        foreach (array_keys(config('locales.supported')) as $l) {
            $this->assertSame([], array_diff($base, array_keys(json_decode(file_get_contents(lang_path("$l.json")), true))), $l);
        }
    }

    public function test_tool_pages_render_with_seo_markup(): void
    {
        $this->get('/pt/baixar-videos-instagram')->assertOk()
            ->assertSee('Baixador de Vídeos do Instagram')->assertSee('FAQPage', false)
            ->assertSee('hreflang="en"', false)->assertDontSee('noindex', false);
        $this->get('/en/instagram-reels-downloader')->assertOk()->assertSee('Reels Downloader');
    }

    public function test_every_tool_page_exists_in_content_locales(): void
    {
        foreach (config('pages.content_locales') as $l) {
            foreach (ToolPages::ids() as $id) {
                $this->get(ToolPages::url($id, $l))->assertOk();
            }
        }
    }

    public function test_untranslated_locale_falls_back_to_english_and_is_noindex(): void
    {
        config(['pages.content_locales' => ['en', 'pt']]);

        $this->get(ToolPages::url('video', 'de'))->assertOk()->assertSee('noindex', false);
    }

    public function test_wrong_slug_for_locale_is_404(): void
    {
        $this->get('/pt/instagram-video-downloader')->assertNotFound();
        $this->get('/en/baixar-videos-instagram')->assertNotFound();
    }

    public function test_story_and_profile_links_get_clear_unsupported_error(): void
    {
        $this->getJson('/api/extract?lang=en&url=https://www.instagram.com/stories/someone/123/')->assertStatus(501);
        $this->getJson('/api/extract?lang=en&url=https://www.instagram.com/someone/')->assertStatus(501);
    }

    public function test_root_redirects_by_visitor_country(): void
    {
        $this->get('/', ['CF-IPCountry' => 'JP'])->assertRedirect('/ja');
        $this->get('/', ['CloudFront-Viewer-Country' => 'BR'])->assertRedirect('/pt');
        $this->get('/', ['CF-IPCountry' => 'HK'])->assertRedirect('/zh-tw');
        $this->get('/', ['CF-IPCountry' => 'EG'])->assertRedirect('/ar');
    }

    public function test_country_wins_over_browser_language(): void
    {
        $this->get('/', ['CF-IPCountry' => 'DE', 'Accept-Language' => 'fr'])->assertRedirect('/de');
    }

    public function test_unknown_country_falls_back_to_browser_language_then_default(): void
    {
        $this->get('/', ['CF-IPCountry' => 'XX', 'Accept-Language' => 'it'])->assertRedirect('/it');
        $this->get('/', ['CF-IPCountry' => 'AQ', 'Accept-Language' => 'xx'])->assertRedirect('/en');
    }

    public function test_chosen_language_is_remembered_over_country(): void
    {
        $this->get('/en')->assertCookie('lang', 'en');
        $this->withCookie('lang', 'en')->get('/', ['CF-IPCountry' => 'JP'])->assertRedirect('/en');
    }

    public function test_every_page_has_tag_manager_and_the_adsense_verification_tag(): void
    {
        foreach (['/pt', '/en/instagram-video-downloader', '/en/guides/instagram-image-sizes'] as $page) {
            $this->get($page)->assertOk()
                ->assertSee('googletagmanager.com/gtm.js?id=GTM-NB2JPBZ4', false)
                ->assertSee('<meta name="google-adsense-account" content="ca-pub-2118765549976668">', false);
        }
    }

    #[DataProvider('adPlacements')]
    public function test_ads_load_only_on_editorial_pages(string $page, bool $hasAds): void
    {
        $script = 'adsbygoogle.js?client=ca-pub-2118765549976668';
        $response = $this->get($page);

        $hasAds ? $response->assertSee($script, false) : $response->assertDontSee($script, false);
    }

    /** @return array<string, array{string, bool}> */
    public static function adPlacements(): array
    {
        return [
            'guide' => ['/en/guides/instagram-image-sizes', true],
            'story guide' => ['/en/instagram-story-downloader', true],
            'home' => ['/en', false],
            'download page' => ['/en/instagram-video-downloader', false],
            'guide index' => ['/en/guides', false],
            'legal page' => ['/en/privacy-policy', false],
            'not found' => ['/en/missing', false],
        ];
    }

    public function test_ads_can_be_enabled_on_download_pages(): void
    {
        config(['services.google.adsense_on_download_pages' => true]);

        $this->get('/en')->assertSee('adsbygoogle.js', false);
        $this->get('/en/privacy-policy')->assertDontSee('adsbygoogle.js', false);
    }

    public function test_story_page_is_a_guide_without_the_download_form(): void
    {
        foreach (config('pages.content_locales') as $locale) {
            $this->get(ToolPages::url('story', $locale))->assertOk()->assertDontSee('id="form"', false)->assertDontSee('"WebApplication"', false);
        }
        $this->get(ToolPages::url('video', 'en'))->assertSee('id="form"', false);
    }

    public function test_not_found_page_is_translated_and_links_back_to_the_site(): void
    {
        $this->get('/pt/nao-existe')->assertNotFound()->assertSee('Página não encontrada')->assertSee(route('home', 'pt'), false);
        $this->get('/xx/yy/zz')->assertNotFound()->assertSee('Page not found');
    }

    public function test_tracking_scripts_are_omitted_when_ids_are_empty(): void
    {
        config(['services.google.tag_manager_id' => null, 'services.google.adsense_client' => null]);

        $this->get('/pt')->assertOk()->assertDontSee('googletagmanager', false)->assertDontSee('adsbygoogle', false);
    }
}
