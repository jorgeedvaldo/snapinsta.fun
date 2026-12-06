<?php

use App\Http\Controllers\DownloadController;
use Illuminate\Support\Facades\Route;

Route::view('/', 'home')->name('home');

Route::middleware('throttle:20,1')->prefix('api')->group(function () {
    Route::get('/extract', [DownloadController::class, 'extract'])->name('extract');
    Route::get('/dl', [DownloadController::class, 'download'])->name('dl');
});
