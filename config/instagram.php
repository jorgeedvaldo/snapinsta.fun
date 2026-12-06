<?php

use App\Services\Instagram\DownloadgramProvider;
use App\Services\Instagram\EmbedProvider;

return [
    /*
     * Media providers, tried in order until one returns media.
     * Set INSTAGRAM_PROVIDERS in .env (comma separated) to change the order or disable one.
     */
    'providers' => explode(',', env('INSTAGRAM_PROVIDERS', 'downloadgram,embed')),

    'provider_classes' => [
        'downloadgram' => DownloadgramProvider::class,
        'embed' => EmbedProvider::class,
    ],
];
