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
    'Ai_Service' => [
    'base_url' => env('AI_SERVICE_URL', 'http://localhost:8001'),
    'timeout'  => env('AI_SERVICE_TIMEOUT', 120),
],

'chat_service' => [
    'base_url' => env('CHAT_SERVICE_URL'),
    'internal_key' => env('CHAT_SERVICE_INTERNAL_KEY'),
    'timeout' => env('CHAT_SERVICE_TIMEOUT', 90),
],
'api' => [
    'base_url' => env('API_BASE_URL', 'http://127.0.0.1:8000/api'),
],


'recommender' => [
    'url' => env('RECOMMENDER_URL', 'http://127.0.0.1:8001'),
    'key' => env('RECOMMENDER_KEY'),
],
'job_recommender' => [
    'url' => env('JOB_RECOMMENDER_URL', 'http://127.0.0.1:9000'),
    'key' => env('RECOMMENDATION_ENGINE_API_KEY'),
],






    'opportunity_recommender' => [
        'url' => env('OPPORTUNITY_RECOMMENDER_URL', 'http://127.0.0.1:8005'),
        'key' => env('OPPORTUNITY_RECOMMENDER_API_KEY', 'sDptMDpkH2n9syn_Y4qqBKFKKt6a7HHSJKFeQJ8sIG8'),
    ],
];
