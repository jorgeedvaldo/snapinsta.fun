<?php

namespace Tests\Unit;

use App\Services\Instagram\EmbedProvider;
use App\Services\InstagramService;
use PHPUnit\Framework\TestCase;

class InstagramServiceTest extends TestCase
{
    public function test_shortcode(): void
    {
        $s = new InstagramService;
        $this->assertSame('Cabc123XYZ', $s->parseShortcode('https://www.instagram.com/reel/Cabc123XYZ/?igsh=1'));
        $this->assertSame('Cabc123XYZ', $s->parseShortcode('https://instagram.com/user/p/Cabc123XYZ/'));
        $this->assertNull($s->parseShortcode('https://evil.com/p/Cabc123XYZ/'));
    }

    public function test_parse_embed(): void
    {
        $s = new EmbedProvider;
        $r = $s->parseEmbed('{"video_url":"https:\/\/x.cdninstagram.com\/v.mp4?a=1&b=2"}');
        $this->assertSame([['type' => 'video', 'url' => 'https://x.cdninstagram.com/v.mp4?a=1&b=2']], $r['items']);
        $i = $s->parseEmbed('<img class="EmbeddedMediaImage" src="https://x.fbcdn.net/a.jpg?x=1&amp;y=2">');
        $this->assertSame('https://x.fbcdn.net/a.jpg?x=1&y=2', $i['items'][0]['url']);
    }

    public function test_cdn_allowlist(): void
    {
        $s = new InstagramService;
        $this->assertTrue($s->isAllowedCdn('https://scontent.cdninstagram.com/a'));
        $this->assertFalse($s->isAllowedCdn('http://169.254.169.254/'));
        $this->assertFalse($s->isAllowedCdn('https://evilcdninstagram.com/'));
    }
}
