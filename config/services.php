<?php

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

    'mailgun' => [
        'domain' => env('MAILGUN_DOMAIN'),
        'secret' => env('MAILGUN_SECRET'),
        'endpoint' => env('MAILGUN_ENDPOINT', 'api.mailgun.net'),
        'scheme' => 'https',
    ],

    'postmark' => [
        'token' => env('POSTMARK_TOKEN'),
    ],

    'razorpay' => [
        'key' => "rzp_live_dc6C4IBvihVRTV",
        'secret' => "V8fCcj5USK2u9521mRZYvrVf",
    ],

    'msgclub' => [
        'api_url' => env('MSGCLUBAPIURL'),
        'auth_key' => env('MSGCLUBAPIKEY'),
        'sender_id' => env('MSGCLUBAPISENDERID'),
    ],

    'ses' => [
        'key' => env('AWS_ACCESS_KEY_ID'),
        'secret' => env('AWS_SECRET_ACCESS_KEY'),
        'region' => env('AWS_DEFAULT_REGION', 'us-east-1'),
    ],

    'instant_api' => [
        'url' => env('INSTANT_API_URL'),
        'token' => env('INSTANT_API_TOKEN'),
    ],

    'delhivery' => [
        'url' => env('DELHIVERY_API_URL', 'https://track.delhivery.com/api'),
        'token' => env('DELHIVERY_API_TOKEN'),
    ],

    'shopify' => [
        'api_key' => env('SHOPIFY_API_KEY'),
        'api_secret' => env('SHOPIFY_API_SECRET'),
        'admin_api_token' => env('ShopifyAdminAPI'),
    ],
];
