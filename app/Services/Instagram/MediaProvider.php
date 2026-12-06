<?php

namespace App\Services\Instagram;

interface MediaProvider
{
    /**
     * Fetch the downloadable media of a public post.
     *
     * Returns null when this provider cannot resolve the post, so the next provider is tried.
     *
     * @return array{items: list<array{type: 'video'|'image', url: string}>, thumb: ?string, caption: string}|null
     */
    public function fetch(string $shortcode, string $url): ?array;
}
