<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Image Upload Constraints
    |--------------------------------------------------------------------------
    |
    | These settings control the validation rules for uploaded product images.
    | Adjust these based on your storage capacity and performance needs.
    |
    */

    'image' => [
        // Maximum file size per image in KB
        'max_size' => env('IMAGE_MAX_SIZE', 10240), // 10MB

        // Minimum number of images for 360° rotation
        'min_count' => env('IMAGE_MIN_COUNT', 8),

        // Maximum number of images (more = smoother but heavier)
        'max_count' => env('IMAGE_MAX_COUNT', 72),

        // Allowed MIME types
        'allowed_types' => [
            'image/jpeg',
            'image/png',
            'image/webp',
        ],

        // Allowed extensions
        'allowed_extensions' => ['jpg', 'jpeg', 'png', 'webp'],
    ],

    /*
    |--------------------------------------------------------------------------
    | Image Optimization
    |--------------------------------------------------------------------------
    |
    | Settings for processing and optimizing uploaded images.
    |
    */

    'optimization' => [
        // Output quality for JPEG/WebP (1-100)
        'quality' => env('IMAGE_QUALITY', 85),

        // Maximum dimensions for viewer images
        'max_width' => 1920,
        'max_height' => 1920,

        // Thumbnail dimensions for dashboard
        'thumb_width' => 300,
        'thumb_height' => 300,

        // Convert all images to WebP for better performance
        'convert_to_webp' => true,
    ],

    /*
    |--------------------------------------------------------------------------
    | Storage Configuration
    |--------------------------------------------------------------------------
    |
    | Define where and how product images are stored.
    |
    */

    'storage' => [
        // Disk to use (see config/filesystems.php)
        'disk' => env('PRODUCTS_DISK', 'products'),

        // Path structure for organized storage
        'paths' => [
            'originals' => 'originals',     // {product_id}/originals/
            'optimized' => 'optimized',     // {product_id}/optimized/
            'thumbnails' => 'thumbnails',   // {product_id}/thumbnails/
        ],
    ],

    /*
    |--------------------------------------------------------------------------
    | Viewer Defaults
    |--------------------------------------------------------------------------
    |
    | Default configuration for the 360° viewer. Users can override
    | some of these settings per product.
    |
    */

    'viewer' => [
        'auto_rotate' => false,
        'auto_rotate_speed' => 5, // frames per second
        'enable_zoom' => true,
        'max_zoom' => 2.0,
        'min_zoom' => 1.0,
        'show_controls' => true,
        'show_fullscreen' => true,
        'enable_touch' => true,
        'invert_drag' => false,
        'background_color' => '#ffffff',
        'loading_color' => '#3b82f6', // Tailwind blue-500
    ],

    /*
    |--------------------------------------------------------------------------
    | Processing Queue
    |--------------------------------------------------------------------------
    |
    | Queue settings for background image processing.
    |
    */

    'queue' => [
        // Queue name for processing jobs
        'name' => env('VIEWER_QUEUE', 'default'),

        // Maximum processing time in seconds
        'timeout' => 300,

        // Number of retry attempts
        'tries' => 3,

        // Backoff between retries (seconds)
        'backoff' => [30, 60, 120],
    ],

    /*
    |--------------------------------------------------------------------------
    | Rate Limiting
    |--------------------------------------------------------------------------
    |
    | Protect against abuse with rate limits.
    |
    */

    'rate_limits' => [
        // Maximum uploads per hour
        'uploads_per_hour' => 10,

        // Maximum products per user (0 = unlimited)
        'max_products' => 0,

        // Maximum views to track per minute (per product)
        'views_per_minute' => 60,
    ],

];
