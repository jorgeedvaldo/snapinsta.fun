<?php

namespace App\Support;

class Guides
{
    /** @return list<string> languages that have the guides section */
    public static function locales(): array
    {
        return array_keys(config('pages.guides'));
    }

    public static function available(string $locale): bool
    {
        return config("pages.guides.$locale") !== null;
    }

    /** @return list<string> */
    public static function ids(): array
    {
        return array_keys(config('pages.guides.en.slugs'));
    }

    public static function idForSlug(string $slug, string $locale): ?string
    {
        return array_search($slug, config("pages.guides.$locale.slugs"), true) ?: null;
    }

    public static function indexUrl(string $locale): string
    {
        return route('guides.index', ['locale' => $locale, 'section' => config("pages.guides.$locale.index")]);
    }

    public static function url(string $id, string $locale): string
    {
        return route('guides.show', [
            'locale' => $locale,
            'section' => config("pages.guides.$locale.index"),
            'guide' => config("pages.guides.$locale.slugs.$id"),
        ]);
    }

    /** Whether the guide embeds an interactive tool. */
    public static function hasTool(string $id): bool
    {
        return in_array($id, ['sizes', 'captions'], true);
    }
}
