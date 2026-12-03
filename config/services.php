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

    'siris_admin' => [
        'name' => env('APP_SIRIS_ADMIN_USER_NAME', 'ADMINISTRADOR DEL SISTEMA SIRIS'),
        'email' => env('APP_SIRIS_ADMIN_USER_EMAIL', 'admin@sesaeqroo.gob.mx'),
        'password' => env('APP_SIRIS_ADMIN_USER_PASSWORD', '12345678'),
    ],

    'api_s3sli' => [
        'name'  => env('APP_API3SLI_NAME', 'SLI'),
        'dominio'  => env('APP_API3SLI_DOMINIO', 'https://apisli.sesaeqroo.gob.mx/'),
        'email'  => env('APP_API3SLI_USER_EMAIL', 'slisesaeqroo@gmail.com'),
        'password'  => env('APP_API3SLI_USER_PASSWORD', 'kP9Scz9vdNcku63i6piv'),
        'client_id'  => env('APP_API3SLI_CLIENT_ID', '019f1a2f-5a36-7210-8656-82aae0f85b8e'),
        'client_secret'  => env('APP_API3SLI_CLIENT_SECRET', 'lSnT9tHLD1tjTOqpSzhTVAqgLtPnFoNlypvLwFyA'),
    ],    

];
