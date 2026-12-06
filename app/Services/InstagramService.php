<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;
use InvalidArgumentException;
use RuntimeException;

/**
 * Extracts media from PUBLIC Instagram posts/reels via the public embed page.
 * Instagram changes this often; adjust parseEmbed() if it breaks.
 */
class InstagramService
{
    private const UA = 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/124.0 Safari/537.36';

    public function parseShortcode(string $input): ?string
    {
        $host = parse_url(trim($input), PHP_URL_HOST);
        $path = parse_url(trim($input), PHP_URL_PATH) ?? '';
        if (! $host || ! preg_match('/(^|\.)instagram\.com$/i', $host)) {
            return null;
        }

        return preg_match('#/(?:p|reels?|tv)/([A-Za-z0-9_-]{5,20})#', $path, $m) ? $m[1] : null;
    }

    /** Stories and whole profiles need an authenticated session, which this app does not use. */
    private function rejectUnsupportedTargets(string $input): void
    {
        $host = parse_url(trim($input), PHP_URL_HOST);
        $path = parse_url(trim($input), PHP_URL_PATH) ?? '';
        if (! $host || ! preg_match('/(^|\.)instagram\.com$/i', $host)) {
            return;
        }
        if (preg_match('#^/stories/#i', $path)) {
            throw new RuntimeException(__('pages.e_story'), 501);
        }
        if (preg_match('#^/[A-Za-z0-9._]+/?$#', $path) && ! preg_match('#^/(p|reels?|tv|explore|stories)/?$#i', $path)) {
            throw new RuntimeException(__('pages.e_profile'), 501);
        }
    }

    /** @return array{code:string,items:array,thumb:?string,caption:string} */
    public function extract(string $url): array
    {
        $this->rejectUnsupportedTargets($url);

        $code = $this->parseShortcode($url)
            ?? throw new InvalidArgumentException(__('e_invalid'));

        $res = Http::withHeaders(['User-Agent' => self::UA, 'Accept-Language' => 'en-US,en;q=0.9'])
            ->timeout(15)
            ->get("https://www.instagram.com/p/{$code}/embed/captioned/");

        if ($res->status() === 404) {
            throw new RuntimeException(__('e_notfound'), 404);
        }
        if (! $res->ok()) {
            throw new RuntimeException(__('e_refused'), 502);
        }

        $parsed = $this->parseEmbed($res->body());
        if (! $parsed['items']) {
            throw new RuntimeException(__('e_nomedia'), 422);
        }

        return ['code' => $code] + $parsed;
    }

    public function parseEmbed(string $html): array
    {
        $items = [];
        $add = function (string $type, ?string $url) use (&$items) {
            if ($url && ! collect($items)->contains('url', $url)) {
                $items[] = ['type' => $type, 'url' => $url];
            }
        };
        $unjson = fn (string $s) => json_decode('"'.$s.'"') ?? $s;
        $unhtml = fn (string $s) => html_entity_decode($s, ENT_QUOTES | ENT_HTML5);

        if (preg_match_all('/"video_url"\s*:\s*"([^"]+)"/', $html, $m)) {
            foreach ($m[1] as $v) {
                $add('video', $unjson($v));
            }
        }
        if (preg_match('/<video[^>]+src="([^"]+)"/i', $html, $m)) {
            $add('video', $unhtml($m[1]));
        }

        $thumbs = [];
        if (preg_match_all('/class="[^"]*EmbeddedMediaImage[^"]*"[^>]*src="([^"]+)"/', $html, $m)) {
            foreach ($m[1] as $v) {
                $thumbs[] = $unhtml($v);
            }
        }
        if (preg_match_all('/"display_url"\s*:\s*"([^"]+)"/', $html, $m)) {
            foreach ($m[1] as $v) {
                $thumbs[] = $unjson($v);
            }
        }
        if (! $items) {
            foreach ($thumbs as $t) {
                $add('image', $t);
            }
        }

        $caption = '';
        if (preg_match('#class="Caption".*?</a>(.*?)<div class="CaptionComments"#s', $html, $m)) {
            $caption = trim(preg_replace('/\s+/', ' ', $unhtml(strip_tags($m[1]))));
        }

        return ['items' => $items, 'thumb' => $thumbs[0] ?? null, 'caption' => $caption];
    }

    /** Only proxy Instagram/Facebook CDNs (prevents SSRF / open proxy). */
    public function isAllowedCdn(?string $url): bool
    {
        $p = parse_url((string) $url);

        return ($p['scheme'] ?? '') === 'https'
            && preg_match('/(^|\.)(cdninstagram\.com|fbcdn\.net)$/i', $p['host'] ?? '') === 1;
    }
}
