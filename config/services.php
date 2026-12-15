<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Third Party Services
    |--------------------------------------------------------------------------
    |
    | This file is for storing the credentials for third party services such
    | as Stripe, Mailgun, SparkPost and others. This file provides a sane
    | default location for this type of information, allowing packages
    | to have a conventional place to find your various credentials.
    |
    */

    'mac' => [
        'url' => env('MAC_API_URL', 'http://127.0.0.1:8002'),
    ],

    'legacy_appeal' => [
        'name' => env('LEGACY_APPEAL_NAME'),
        'shid' => env('LEGACY_APPEAL_SHID'),
        'password' => env('LEGACY_APPEAL_PASSWORD'),
    ],

    'mgov_sms' => [
        'url' => env('MGOV_SMS_URL', 'https://mgov.gov.go.tz/gateway/sms/v2/send-sms'),
        'api_key' => env('MGOV_SMS_API_KEY'),
        'system_id' => env('MGOV_SMS_SYSTEM_ID'),
        'service_id' => env('MGOV_SMS_SERVICE_ID', '2240'),
        'sender_id' => env('MGOV_SMS_SENDER_ID', '15200'),
    ],

    'mailgun' => [
        'domain' => env('MAILGUN_DOMAIN'),
        'secret' => env('MAILGUN_SECRET'),
        'endpoint' => env('MAILGUN_ENDPOINT', 'api.mailgun.net'),
    ],

    'postmark' => [
        'token' => env('POSTMARK_TOKEN'),
    ],

    'ses' => [
        'key' => env('AWS_ACCESS_KEY_ID'),
        'secret' => env('AWS_SECRET_ACCESS_KEY'),
        'region' => env('AWS_DEFAULT_REGION', 'us-east-1'),
    ],

    'sparkpost' => [
        'secret' => env('SPARKPOST_SECRET'),
    ],

    'stripe' => [
        'model' => App\User::class,
        'key' => env('STRIPE_KEY'),
        'secret' => env('STRIPE_SECRET'),
        'webhook' => [
            'secret' => env('STRIPE_WEBHOOK_SECRET'),
            'tolerance' => env('STRIPE_WEBHOOK_TOLERANCE', 300),
        ],
    ],

];
