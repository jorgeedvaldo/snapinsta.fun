<?php

use App\Http\Controllers\DownloadController;
use App\Http\Controllers\ToolPageController;
use App\Support\LocaleResolver;
use App\Support\ToolPages;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

$locales = implode('|', array_keys(config('locales.supported')));
$slugs = implode('|', array_map('preg_quote', ToolPages::allSlugs()));

Route::get('/sitemap.xml', [ToolPageController::class, 'sitemap']);
Route::get('/robots.txt', [ToolPageController::class, 'robots']);

// "/" -> remembered choice, visitor country, browser language, default (302: it depends on the visitor)
Route::get('/', function (Request $request, LocaleResolver $resolver) {
    return redirect()
        ->route('home', ['locale' => $resolver->resolve($request)])
        ->header('Vary', 'Cookie, Accept-Language, CF-IPCountry, CloudFront-Viewer-Country, X-Vercel-IP-Country');
});

Route::get('/{locale}', fn () => view('home'))->where('locale', $locales)->name('home');
Route::get('/{locale}/{slug}', [ToolPageController::class, 'show'])->where(['locale' => $locales, 'slug' => $slugs])->name('tool');

Route::middleware('throttle:20,1')->prefix('api')->group(function () {
    Route::get('/extract', [DownloadController::class, 'extract'])->name('extract');
    Route::get('/dl', [DownloadController::class, 'download'])->name('dl');
});
