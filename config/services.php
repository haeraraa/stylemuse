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

    'rajaongkir' => [
        // Komerce-era RajaOngkir API (rajaongkir.komerce.id). Key from the "Shipping Cost" section of the Komerce dashboard.
        'api_key' => env('RAJAONGKIR_API_KEY', ''),
        'base_url' => env('RAJAONGKIR_BASE_URL', 'https://rajaongkir.komerce.id/api/v1'),
        // Destination ID of the store's location (find it with: php artisan rajaongkir:search "kebayoran baru")
        'origin_id' => env('RAJAONGKIR_ORIGIN_ID', ''),
        // Couriers to quote, colon separated (see RajaOngkir docs for supported codes)
        'couriers' => env('RAJAONGKIR_COURIERS', 'jne:sicepat:jnt:anteraja'),
        // Products have no weight column yet, so every item is assumed to weigh this many grams
        'default_item_weight' => (int) env('RAJAONGKIR_ITEM_WEIGHT', 500),
        'timeout' => (int) env('RAJAONGKIR_TIMEOUT', 10),
    ],

    'midtrans' => [
        'merchant_id' => env('MIDTRANS_MERCHANT_ID', ''),
        'client_key' => env('MIDTRANS_CLIENT_KEY', ''),
        'server_key' => env('MIDTRANS_SERVER_KEY', ''),
        'is_production' => filter_var(env('MIDTRANS_IS_PRODUCTION', false), FILTER_VALIDATE_BOOLEAN),
    ],

];
