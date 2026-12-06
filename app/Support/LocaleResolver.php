<?php

namespace App\Support;

use Illuminate\Http\Request;

class LocaleResolver
{
    /** Remembered choice, then visitor country, then browser language, then the default locale. */
    public function resolve(Request $request): string
    {
        return $this->fromCookie($request)
            ?? $this->fromCountry($request)
            ?? $this->fromAcceptLanguage($request)
            ?? config('locales.default');
    }

    public function fromCookie(Request $request): ?string
    {
        $locale = $request->cookie('lang');

        return is_string($locale) && $this->isSupported($locale) ? $locale : null;
    }

    public function fromCountry(Request $request): ?string
    {
        $country = $this->countryCode($request);
        if ($country === null) {
            return null;
        }

        foreach (config('geo.country_locale') as $locale => $countries) {
            if (in_array($country, $countries, true) && $this->isSupported($locale)) {
                return $locale;
            }
        }

        return null;
    }

    public function countryCode(Request $request): ?string
    {
        foreach (config('geo.country_headers') as $header) {
            $value = strtoupper(trim((string) $request->header($header)));
            // Cloudflare uses XX (unknown) and T1 (Tor); real codes are two letters.
            if (preg_match('/^[A-Z]{2}$/', $value) && ! in_array($value, ['XX', 'ZZ'], true)) {
                return $value;
            }
        }

        return null;
    }

    public function fromAcceptLanguage(Request $request): ?string
    {
        foreach ($request->getLanguages() as $language) {
            $language = strtolower(str_replace('_', '-', $language));
            $base = explode('-', $language)[0];
            $candidate = match ($language) {
                'zh-hans' => 'zh-cn',
                'zh-hant' => 'zh-tw',
                default => $this->isSupported($language) ? $language : ($base !== 'zh' ? $base : null),
            };
            if ($candidate !== null && $this->isSupported($candidate)) {
                return $candidate;
            }
        }

        return null;
    }

    private function isSupported(string $locale): bool
    {
        return array_key_exists($locale, config('locales.supported'));
    }
}
