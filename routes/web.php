<?php

use App\Http\Controllers\ContactController;
use App\Http\Controllers\DownloadController;
use App\Http\Controllers\GuideController;
use App\Http\Controllers\SitemapController;
use App\Http\Controllers\ToolPageController;
use App\Support\LocaleResolver;
use App\Support\ToolPages;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

$locales = implode('|', array_keys(config('locales.supported')));
$slugs = implode('|', array_map('preg_quote', ToolPages::allSlugs()));
$contactSlugs = implode('|', array_map(fn (string $l): string => preg_quote(ToolPages::slug('contact', $l)), array_keys(config('locales.supported'))));
$guideLocales = implode('|', array_keys(config('pages.guides')));
$guideSections = implode('|', array_map('preg_quote', array_column(config('pages.guides'), 'index')));

Route::get('/sitemap_index.xml', [SitemapController::class, 'index'])->name('sitemap.index');
Route::redirect('/sitemap.xml', '/sitemap_index.xml', 301);
Route::get('/sitemap-{locale}.xml', [SitemapController::class, 'locale'])->where('locale', $locales)->name('sitemap.locale');
Route::get('/robots.txt', [SitemapController::class, 'robots']);

// "/" -> remembered choice, visitor country, browser language, default (302: it depends on the visitor)
Route::get('/', function (Request $request, LocaleResolver $resolver) {
    return redirect()
        ->route('home', ['locale' => $resolver->resolve($request)])
        ->header('Vary', 'Cookie, Accept-Language, CF-IPCountry, CloudFront-Viewer-Country, X-Vercel-IP-Country');
});

Route::get('/{locale}', fn () => view('home'))->where('locale', $locales)->name('home');
Route::get('/{locale}/sitemap', [SitemapController::class, 'page'])->where('locale', $locales)->name('sitemap.page');
Route::get('/{locale}/{section}', [GuideController::class, 'index'])->where(['locale' => $guideLocales, 'section' => $guideSections])->name('guides.index');
Route::get('/{locale}/{section}/{guide}', [GuideController::class, 'show'])->where(['locale' => $guideLocales, 'section' => $guideSections])->name('guides.show');
Route::get('/{locale}/{slug}', [ToolPageController::class, 'show'])->where(['locale' => $locales, 'slug' => $slugs])->name('tool');
Route::post('/{locale}/{slug}', [ContactController::class, 'send'])->where(['locale' => $locales, 'slug' => $contactSlugs])->name('contact.send');

Route::middleware('throttle:20,1')->prefix('api')->group(function () {
    Route::get('/extract', [DownloadController::class, 'extract'])->name('extract');
    Route::get('/dl', [DownloadController::class, 'download'])->name('dl');
});
