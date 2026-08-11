<?php

declare(strict_types=1);

return [

    /*
    |--------------------------------------------------------------------------
    | Third Party Services
    |--------------------------------------------------------------------------
    |
    | This file is for storing the credentials for third party services such
    | as Mailgun, Postmark, AWS and more. This file provides the de facto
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

    'abacatepay' => [
        'base_url' => env('ABACATEPAY_BASE_URL', 'https://api.abacatepay.com/v2'),
        'token' => env('ABACATEPAY_API_KEY'),
        'webhook_secret' => env('ABACATEPAY_WEBHOOK_SECRET'),
        'webhook_public_key' => env('ABACATEPAY_WEBHOOK_PUBLIC_KEY'),
        'expires_in' => (int) env('ABACATEPAY_EXPIRES_IN', 3600),

        /**
         * Ids dos produtos já cadastrados na AbacatePay. Preenchidos aqui, o seeder grava
         * direto no plano e o PlanObserver não cria nem apaga nada no gateway.
         */
        'products' => [
            'essential' => env('ABACATEPAY_PRODUCT_ESSENTIAL'),
            'complete' => env('ABACATEPAY_PRODUCT_COMPLETE'),
            'premium' => env('ABACATEPAY_PRODUCT_PREMIUM'),
        ],
        'max_installments' => (int) env('ABACATEPAY_MAX_INSTALLMENTS', 6),
    ],

    'google' => [
        'client_id' => env('GOOGLE_CLIENT_ID'),
        'client_secret' => env('GOOGLE_CLIENT_SECRET'),
        'redirect' => env('GOOGLE_REDIRECT_URI'),
    ],

];
