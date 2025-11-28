<?php

/*
 * This file is part of the Laravel Cloudinary package.
 *
 * For the full copyright and license information, please view the LICENSE
 * file that was distributed with this source code.
 */

return [

    /*
    |--------------------------------------------------------------------------
    | Cloudinary Configuration
    |--------------------------------------------------------------------------
    |
    | An HTTP or HTTPS URL to notify your application (a webhook) when the process of uploads, deletes, and any API
    | that accepts notification_url has completed.
    |
    |
    */
    'notification_url' => env('CLOUDINARY_NOTIFICATION_URL'),

    /*
    |--------------------------------------------------------------------------
    | Cloudinary Configuration
    |--------------------------------------------------------------------------
    |
    | Here you may configure your Cloudinary settings. Cloudinary is a cloud hosted
    | media management service for all file uploads, storage, delivery and transformation needs.
    |
    |
    */
    'cloud_url' => env('CLOUDINARY_URL', 'cloudinary://576838447159577:aZUkJS1uCuDC5cbe4kv9POOFrZg@dy5wql9kj'),

    /**
     * Upload Preset From Cloudinary Dashboard
     */
    'upload_preset' => env('CLOUDINARY_UPLOAD_PRESET', 'bellfieldsapartments/images'),

    /**
     * Route to get cloud_image_url from Blade Upload Widget
     */
    'upload_route' => env('CLOUDINARY_UPLOAD_ROUTE'),
    'key' => env('CLOUDINARY_API_KEY', '576838447159577'),

    /**
     * Controller action to get cloud_image_url from Blade Upload Widget
     */
    'upload_action' => env('CLOUDINARY_UPLOAD_ACTION'),

    'cloud' => [
        'cloud_name' => env('CLOUDINARY_CLOUD_NAME', 'dy5wql9kj'),
        'api_key'    => env('CLOUDINARY_API_KEY', '576838447159577'),
        'api_secret' => env('CLOUDINARY_API_SECRET', 'aZUkJS1uCuDC5cbe4kv9POOFrZg'),
    ],
    'url' => [
        'secure' => env('CLOUDINARY_SECURE', true),
    ],
];
