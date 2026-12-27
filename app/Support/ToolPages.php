<?php

namespace App\Support;

class ToolPages
{
    /** @return list<string> */
    public static function ids(): array
    {
        return config('pages.ids');
    }

    public static function slug(string $id, string $locale): string
    {
        return config("pages.slugs.$locale.$id") ?? config("pages.slugs.en.$id");
    }

    /** @return list<string> about / legal pages */
    public static function infoIds(): array
    {
        return config('pages.info_ids');
    }

    public static function isInfoPage(string $id): bool
    {
        return in_array($id, self::infoIds(), true);
    }

    /** Some tool pages only explain how to do something and have no download box. */
    public static function hasForm(string $id): bool
    {
        return ! in_array($id, config('pages.without_form'), true);
    }

    /** Resolves a tool or info page id from its slug in the given locale. */
    public static function idForSlug(string $slug, string $locale): ?string
    {
        foreach ([...self::ids(), ...self::infoIds()] as $id) {
            if (self::slug($id, $locale) === $slug) {
                return $id;
            }
        }

        return null;
    }

    /** @return list<string> every slug used by any locale (for the route constraint) */
    public static function allSlugs(): array
    {
        $slugs = [];
        foreach (config('pages.slugs') as $set) {
            $slugs = array_merge($slugs, array_values($set));
        }

        return array_values(array_unique($slugs));
    }

    public static function hasContent(string $locale): bool
    {
        return in_array($locale, config('pages.content_locales'), true);
    }

    public static function url(string $id, string $locale): string
    {
        return route('tool', ['locale' => $locale, 'slug' => self::slug($id, $locale)]);
    }
}
