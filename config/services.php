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

    'monnify' => [
        'base_url' => env('MONNIFY_BASE_URL'),
        'source_account' => env('MONNIFY_WALLET_ACCOUNT_NUMBER'),
        'username' => env('MONNIFY_USERNAME'),
        'password' => env('MONNIFY_PASSWORD'),
        'api_key' => env('MONNIFY_API_KEY'),
        'secret_key' => env('MONNIFY_SECRET_KEY'),
        'contract_code' => env('MONNIFY_CONTRACT_CODE'),
        'wallet_account_number' => env('MONNIFY_WALLET_ACCOUNT_NUMBER'),
    ],

    'paystack' => [
        'base_url' => env('PAYSATCK_BASE_URL'),
        'secret_key' => env('PAYSATCK_SECRET_KEY'),
        'api_key' => env('PAYSATCK_API_KET'),
    ],

    'flutterwave' => [
        'base_url' => env('FLUTTERWAVE_BASE_URL'),
        'secret_key' => env('FLUTTERWAVE_SECRET_KEY'),
        'api_key' => env('FLUTTERWAVE_API_KEY'),
    ],

    'yournotify' => [
        'host' => 'smtp.yournotify.com',
        'username' => "bellfieldsapartments",
        'password' => "eyJhbGciOiJIUzI1NiIsInR5cCI6IkpXVCJ9.eyJpZCI6ImMzNjlhY2UwLTAxMWUtNDg4OS1hMDI0LTQzYTRmMWE5OTNkNy0zNjgwIiwiaWF0IjoxNzU5NDgzNjMyfQ.soWdEno8GpCmOi3rCFhVuYH9KjtZYx0M-QZEPIzN1BA",
        'port' => "587",
    ],

    'reply' => [
        'info' => "info@bellfieldsapartments.africa",
        'no_reply' => "Bell Fields Apartments",
        'help' => "info@bellfieldsapartments.africa",
        'help_desk' =>  "Bell Fields Apartments",
    ],

    'slack' => [
        'notifications' => [
            'bot_user_oauth_token' => env('SLACK_BOT_USER_OAUTH_TOKEN'),
            'channel' => env('SLACK_BOT_USER_DEFAULT_CHANNEL'),
        ],
    ],

];
