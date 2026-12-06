<?php

namespace App\Services\Instagram;

use Illuminate\Support\Facades\Http;
use Throwable;

/**
 * Resolves media through downloadgram.org's public form endpoint.
 *
 * Its response is a JavaScript snippet whose links are cdn.downloadgram.org URLs carrying a JWT;
 * the JWT payload holds the original Instagram CDN URL, which is what we keep.
 * Third-party service: it may change or block us at any time.
 */
class DownloadgramProvider implements MediaProvider
{
    public function __construct(private string $endpoint = 'https://api.downloadgram.org/media') {}

    public function fetch(string $shortcode, string $url): ?array
    {
        try {
            $response = Http::asForm()
                ->withHeaders([
                    'User-Agent' => 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/124.0 Safari/537.36',
                    'Origin' => 'https://downloadgram.org',
                    'Referer' => 'https://downloadgram.org/',
                ])
                ->timeout(30)
                ->post($this->endpoint, ['url' => "https://www.instagram.com/p/{$shortcode}/", 'v' => 3, 'lang' => 'en']);
        } catch (Throwable) {
            return null;
        }

        if (! $response->ok()) {
            return null;
        }

        $parsed = $this->parseResponse($response->body());

        return $parsed['items'] ? $parsed : null;
    }

    /**
     * @return array{items: list<array{type: string, url: string}>, thumb: ?string, caption: string}
     */
    public function parseResponse(string $script): array
    {
        $html = preg_replace_callback('/\\\\x([0-9a-fA-F]{2})/', fn (array $match): string => chr(hexdec($match[1])), $script);

        $items = [];
        $thumb = null;

        if (preg_match_all('/(poster|src|href)\s*=\s*"(https:\/\/cdn\.downloadgram\.org\/\?token=[\w.-]+)"/', $html, $matches, PREG_SET_ORDER)) {
            foreach ($matches as [, $attribute, $link]) {
                $media = $this->decodeToken($link);
                if ($media === null) {
                    continue;
                }
                $type = str_ends_with(strtolower($media['filename']), '.mp4') ? 'video' : 'image';

                if ($attribute === 'poster' || ($attribute === 'src' && $type === 'image')) {
                    $thumb ??= $media['url'];
                }
                if ($attribute === 'href' && ! collect($items)->contains('url', $media['url'])) {
                    $items[] = ['type' => $type, 'url' => $media['url']];
                }
            }
        }

        return ['items' => $items, 'thumb' => $thumb, 'caption' => ''];
    }

    /**
     * @return array{filename: string, url: string}|null
     */
    private function decodeToken(string $link): ?array
    {
        parse_str((string) parse_url($link, PHP_URL_QUERY), $query);
        $parts = explode('.', (string) ($query['token'] ?? ''));
        if (count($parts) !== 3) {
            return null;
        }

        $payload = json_decode((string) base64_decode(strtr($parts[1], '-_', '+/'), true), true);
        if (! is_array($payload) || ! is_string($payload['url'] ?? null)) {
            return null;
        }

        return ['filename' => (string) ($payload['filename'] ?? ''), 'url' => $payload['url']];
    }
}
