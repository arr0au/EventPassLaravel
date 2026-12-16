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

    'jornada' => [
        'login_url' => env('JORNADA_LOGIN_URL', 'https://eventpass.duckdns.org/login'),
        'partylan_primer_torn_url' => env('JORNADA_PARTYLAN_PRIMER_TORN_URL', 'https://forms.gle/WXiNavSNyQ2mpkXQA'),
        'partylan_segon_torn_url' => env('JORNADA_PARTYLAN_SEGON_TORN_URL', 'https://forms.gle/b6WgNaPCtEmFroMC6'),
        'escanejadors_porta' => array_filter(array_map('trim', explode(',', (string) env('JORNADA_ESCANEJADORS_PORTA', 'RROWRIS,Iker Cebrián Álvarez,Àlex Jiménez Sánchez')))),
    ],

    'slack' => [
        'notifications' => [
            'bot_user_oauth_token' => env('SLACK_BOT_USER_OAUTH_TOKEN'),
            'channel' => env('SLACK_BOT_USER_DEFAULT_CHANNEL'),
        ],
    ],

];
