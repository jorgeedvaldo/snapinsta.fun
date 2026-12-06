<?php

namespace Tests\Feature;

use Illuminate\Support\Facades\Http;
use Tests\TestCase;

class DownloadTest extends TestCase
{
    public function test_home_loads(): void
    {
        $this->get('/pt')->assertOk()->assertSee('SnapInsta');
    }

    public function test_extract_with_fake_instagram(): void
    {
        Http::fake(['www.instagram.com/*' => Http::response('{"video_url":"https:\/\/a.cdninstagram.com\/v.mp4"}')]);
        $this->getJson('/api/extract?url=https://www.instagram.com/reel/Cabc123XYZ/')
            ->assertOk()->assertJsonPath('items.0.type', 'video');
    }

    public function test_extract_rejects_bad_url(): void
    {
        $this->getJson('/api/extract?url=https://example.com/x')->assertStatus(400);
    }

    public function test_extract_private_post(): void
    {
        Http::fake(['www.instagram.com/*' => Http::response('', 404)]);
        $this->getJson('/api/extract?url=https://www.instagram.com/p/Cabc123XYZ/')->assertStatus(404);
    }

    public function test_dl_blocks_non_cdn(): void
    {
        $this->getJson('/api/dl?url=http://127.0.0.1/')->assertStatus(400);
    }

    public function test_root_redirects_by_accept_language(): void
    {
        $this->get('/', ['Accept-Language' => 'ja,en;q=0.5'])->assertRedirect('/ja');
        $this->get('/', ['Accept-Language' => 'zh-TW'])->assertRedirect('/zh-tw');
        $this->get('/', ['Accept-Language' => 'xx'])->assertRedirect('/pt');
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
            ->assertStatus(400)->assertJsonPath('error', 'Ungültige URL. Füge den Link eines öffentlichen Instagram-Beitrags, Reels oder Videos ein.');
    }

    public function test_translation_files_are_complete(): void
    {
        $base = array_keys(json_decode(file_get_contents(lang_path('en.json')), true));
        foreach (array_keys(config('locales.supported')) as $l) {
            $this->assertSame([], array_diff($base, array_keys(json_decode(file_get_contents(lang_path("$l.json")), true))), $l);
        }
    }
}
