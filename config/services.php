<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Third Party Services
    |--------------------------------------------------------------------------
    |
    | This file is for storing the credentials for third party services such
    | as Meta (Facebook/Instagram Lead Ads), Mailgun, Postmark, AWS, etc.
    |
    */

    'postmark' => [
        'token' => env('POSTMARK_TOKEN'),
    ],

    'ses' => [
        'key' => env('AWS_ACCESS_KEY_ID'),
        'secret' => env('AWS_SECRET_ACCESS_KEY'),
        'region' => env('AWS_DEFAULT_REGION', 'us-east-1'),
    ],

    'resend' => [
        'key' => env('RESEND_KEY'),
    ],

    'slack' => [
        'notifications' => [
            'bot_user_oauth_token' => env('SLACK_BOT_USER_OAUTH_TOKEN'),
            'channel' => env('SLACK_BOT_USER_DEFAULT_CHANNEL'),
        ],
    ],

    /*
    |--------------------------------------------------------------------------
    | Meta Lead Ads Integration
    |--------------------------------------------------------------------------
    |
    | Configuration for Facebook & Instagram Lead Ads real-time webhook
    | ingestion and Meta Graph API data retrieval.
    |
    */
    'meta' => [
        'verify_token'       => env('META_WEBHOOK_VERIFY_TOKEN', 'doxa_meta_verify_token_2026'),
        'page_access_token'  => env('META_PAGE_ACCESS_TOKEN'),
        'app_secret'         => env('META_APP_SECRET'),
        'graph_version'      => env('META_GRAPH_VERSION', 'v19.0'),
        'default_business_id' => env('META_DEFAULT_BUSINESS_ID', 1),
    ],

    /*
    |--------------------------------------------------------------------------
    | WhatsApp Cloud & Gateway Integration
    |--------------------------------------------------------------------------
    */
    'whatsapp' => [
        'provider'          => env('WHATSAPP_PROVIDER', 'log'), // 'log', 'meta_cloud', 'ultramsg', 'generic'
        'meta_phone_id'     => env('WHATSAPP_META_PHONE_ID'),
        'meta_access_token' => env('WHATSAPP_META_ACCESS_TOKEN'),
        'api_url'           => env('WHATSAPP_API_URL'),
        'api_token'         => env('WHATSAPP_API_TOKEN'),
        'instance_id'       => env('WHATSAPP_INSTANCE_ID'),
    ],

];
