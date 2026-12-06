<?php

use App\Http\Controllers\DownloadController;
use App\Http\Controllers\ToolPageController;
use App\Support\ToolPages;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

$locales = implode('|', array_keys(config('locales.supported')));
$slugs = implode('|', array_map('preg_quote', ToolPages::allSlugs()));

Route::get('/sitemap.xml', [ToolPageController::class, 'sitemap']);
Route::get('/robots.txt', [ToolPageController::class, 'robots']);

// "/" -> best language from Accept-Language, else default
Route::get('/', function (Request $request) {
    $supported = array_keys(config('locales.supported'));
    $pick = null;
    foreach ($request->getLanguages() as $l) {
        $l = strtolower(str_replace('_', '-', $l));
        if (in_array($l, $supported, true)) {
            $pick = $l;
            break;
        }
        if ($l === 'zh-hans') {
            $pick = 'zh-cn';
            break;
        }
        if ($l === 'zh-hant') {
            $pick = 'zh-tw';
            break;
        }
        if (in_array($base = explode('-', $l)[0], $supported, true) && $base !== 'zh') {
            $pick = $base;
            break;
        }
    }

    return redirect()->route('home', ['locale' => $pick ?? config('locales.default')]);
});

Route::get('/{locale}', fn () => view('home'))->where('locale', $locales)->name('home');
Route::get('/{locale}/{slug}', [ToolPageController::class, 'show'])->where(['locale' => $locales, 'slug' => $slugs])->name('tool');

Route::middleware('throttle:20,1')->prefix('api')->group(function () {
    Route::get('/extract', [DownloadController::class, 'extract'])->name('extract');
    Route::get('/dl', [DownloadController::class, 'download'])->name('dl');
});
