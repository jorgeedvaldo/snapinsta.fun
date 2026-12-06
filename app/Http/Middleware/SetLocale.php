<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cookie;

class SetLocale
{
    /** Locale comes from the {locale} route segment, or ?lang= for API calls. */
    public function handle(Request $request, Closure $next)
    {
        $supported = config('locales.supported');
        $locale = $request->route('locale') ?? $request->query('lang');
        app()->setLocale(isset($supported[$locale]) ? $locale : config('locales.default'));

        // Remember an explicitly visited language so "/" sends the visitor back to it.
        if ($request->isMethod('GET') && $request->route('locale') !== null && isset($supported[$locale])) {
            Cookie::queue('lang', $locale, 60 * 24 * 365);
        }

        return $next($request);
    }
}
