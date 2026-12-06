<?php

namespace App\Services\Instagram;

use Illuminate\Support\Facades\Http;
use Throwable;

/**
 * Reads Instagram's public embed page. Instagram serves an error page to most datacenter IPs,
 * so this mainly works from residential connections.
 */
class EmbedProvider implements MediaProvider
{
    private const USER_AGENT = 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/124.0 Safari/537.36';

    public function fetch(string $shortcode, string $url): ?array
    {
        try {
            $response = Http::withHeaders(['User-Agent' => self::USER_AGENT, 'Accept-Language' => 'en-US,en;q=0.9'])
                ->timeout(15)
                ->get("https://www.instagram.com/p/{$shortcode}/embed/captioned/");
        } catch (Throwable) {
            return null;
        }

        if (! $response->ok()) {
            return null;
        }

        $parsed = $this->parseEmbed($response->body());

        return $parsed['items'] ? $parsed : null;
    }

    /**
     * @return array{items: list<array{type: string, url: string}>, thumb: ?string, caption: string}
     */
    public function parseEmbed(string $html): array
    {
        $items = [];
        $addItem = function (string $type, ?string $mediaUrl) use (&$items): void {
            if ($mediaUrl && ! collect($items)->contains('url', $mediaUrl)) {
                $items[] = ['type' => $type, 'url' => $mediaUrl];
            }
        };
        $decodeJson = fn (string $value): string => json_decode('"'.$value.'"') ?? $value;
        $decodeHtml = fn (string $value): string => html_entity_decode($value, ENT_QUOTES | ENT_HTML5);

        if (preg_match_all('/"video_url"\s*:\s*"([^"]+)"/', $html, $matches)) {
            foreach ($matches[1] as $value) {
                $addItem('video', $decodeJson($value));
            }
        }
        if (preg_match('/<video[^>]+src="([^"]+)"/i', $html, $match)) {
            $addItem('video', $decodeHtml($match[1]));
        }

        $thumbs = [];
        if (preg_match_all('/class="[^"]*EmbeddedMediaImage[^"]*"[^>]*src="([^"]+)"/', $html, $matches)) {
            foreach ($matches[1] as $value) {
                $thumbs[] = $decodeHtml($value);
            }
        }
        if (preg_match_all('/"display_url"\s*:\s*"([^"]+)"/', $html, $matches)) {
            foreach ($matches[1] as $value) {
                $thumbs[] = $decodeJson($value);
            }
        }
        if (! $items) {
            foreach ($thumbs as $thumb) {
                $addItem('image', $thumb);
            }
        }

        $caption = '';
        if (preg_match('#class="Caption".*?</a>(.*?)<div class="CaptionComments"#s', $html, $match)) {
            $caption = trim(preg_replace('/\s+/', ' ', $decodeHtml(strip_tags($match[1]))));
        }

        return ['items' => $items, 'thumb' => $thumbs[0] ?? null, 'caption' => $caption];
    }
}
