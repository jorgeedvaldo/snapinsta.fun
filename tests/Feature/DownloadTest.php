<?php

namespace Tests\Feature;

use Illuminate\Support\Facades\Http;
use Tests\TestCase;

class DownloadTest extends TestCase
{
    public function test_home_loads(): void
    {
        $this->get('/')->assertOk()->assertSee('SnapInsta');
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
}
