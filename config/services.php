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
        /**
         * Chave pública da AbacatePay usada como segredo do HMAC-SHA256 da assinatura
         * (header X-Webhook-Signature). É a mesma para todas as contas e está publicada
         * na documentação, por isso fica fixa aqui em vez de vir do .env.
         *
         * @see https://docs.abacatepay.com — Webhooks > Verificação e Segurança
         */
        'webhook_public_key' => 't9dXRhHHo3yDEj5pVDYz0frf7q6bMKyMRmxxCPIPp3RCplBfXRxqlC6ZpiWmOqj4L63qEaeUOtrCI8P0VMUgo6iIga2ri9ogaHFs0WIIywSMg0q7RmBfybe1E5XJcfC4IW3alNqym0tXoAKkzvfEjZxV6bE0oG2zJrNNYmUCKZyV0KZ3JS8Votf9EAWWYdiDkMkpbMdPggfh1EqHlVkMiTady6jOR3hyzGEHrIz2Ret0xHKMbiqkr9HS1JhNHDX9',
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
