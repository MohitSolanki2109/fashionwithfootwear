<?php
return [
    // Environment: 'development' or 'production'
    'environment' => 'development',

    // Database configuration
    'database' => [
        'host' => 'localhost',
        'username' => 'root',
        'password' => '',
        'dbname' => 'my_database',
        'charset' => 'utf8mb4'
    ],

    // Site settings
    'site' => [
        'name' => 'My Website',
        'url' => 'http://localhost/mywebsite/',
        'admin_email' => 'admin@mywebsite.com'
    ],

    // Features / Toggles
    'features' => [
        'debug_mode' => true,
        'enable_cache' => false
    ],

    // API keys
    'api_keys' => [
        'google_maps' => 'YOUR_GOOGLE_MAPS_API_KEY',
        'other_service' => 'YOUR_OTHER_API_KEY'
    ]
];
?>
