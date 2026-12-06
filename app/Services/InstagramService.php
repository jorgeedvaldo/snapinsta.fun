<?php

namespace App\Services;

use App\Services\Instagram\MediaProvider;
use InvalidArgumentException;
use RuntimeException;

/**
 * Extracts media from PUBLIC Instagram posts/reels, trying the providers in config/instagram.php in order.
 */
class InstagramService
{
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

    /** @return array{code: string, items: list<array{type: string, url: string}>, thumb: ?string, caption: string} */
    public function extract(string $url): array
    {
        $this->rejectUnsupportedTargets($url);

        $code = $this->parseShortcode($url)
            ?? throw new InvalidArgumentException(__('e_invalid'));

        foreach (config('instagram.providers') as $name) {
            $class = config('instagram.provider_classes.'.trim($name));
            if ($class === null) {
                continue;
            }

            /** @var MediaProvider $provider */
            $provider = app($class);
            $result = $provider->fetch($code, $url);
            if ($result === null) {
                continue;
            }

            $result['items'] = array_values(array_filter($result['items'], fn (array $item): bool => $this->isAllowedCdn($item['url'])));
            if ($result['items']) {
                return ['code' => $code] + $result;
            }
        }

        throw new RuntimeException(__('e_nomedia'), 422);
    }

    /** Only proxy Instagram/Facebook CDNs (prevents SSRF / open proxy). */
    public function isAllowedCdn(?string $url): bool
    {
        $p = parse_url((string) $url);

        return ($p['scheme'] ?? '') === 'https'
            && preg_match('/(^|\.)(cdninstagram\.com|fbcdn\.net)$/i', $p['host'] ?? '') === 1;
    }
}
