<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Third Party Services
    |--------------------------------------------------------------------------
    |
    | This file is for storing the credentials for third party services such
    | as Resend, Postmark, AWS, and more. This file provides the de facto
    | location for this type of information, allowing packages to have
    | a conventional file to locate the various service credentials.
    |
    */

    'postmark' => [
        'key' => env('POSTMARK_API_KEY'),
    ],

    'resend' => [
        'key' => env('RESEND_API_KEY'),
    ],

    'ses' => [
        'key' => env('AWS_ACCESS_KEY_ID'),
        'secret' => env('AWS_SECRET_ACCESS_KEY'),
        'region' => env('AWS_DEFAULT_REGION', 'us-east-1'),
    ],

    'slack' => [
        'notifications' => [
            'bot_user_oauth_token' => env('SLACK_BOT_USER_OAUTH_TOKEN'),
            'channel' => env('SLACK_BOT_USER_DEFAULT_CHANNEL'),
        ],
    ],

    'contact_email' => env('SITE_CONTACT_EMAIL', 'contact@snapinsta.fun'),

    'google' => [
        'tag_manager_id' => env('GOOGLE_TAG_MANAGER_ID', 'GTM-NB2JPBZ4'),
        'adsense_client' => env('GOOGLE_ADSENSE_CLIENT', 'ca-pub-2118765549976668'),
        // Ads load only on editorial pages. Google's publisher policies restrict pages that help download
        // streaming video when the content provider prohibits it, so download pages stay ad-free by default.
        'adsense_on_download_pages' => (bool) env('ADSENSE_ON_DOWNLOAD_PAGES', false),
    ],

];
