<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

class SetLocale
{
    /** Locale comes from the {locale} route segment, or ?lang= for API calls. */
    public function handle(Request $request, Closure $next)
    {
        $supported = config('locales.supported');
        $locale = $request->route('locale') ?? $request->query('lang');
        app()->setLocale(isset($supported[$locale]) ? $locale : config('locales.default'));

        return $next($request);
    }
}
