<?php

// config for Rajentrivedi/LocalMail
return [
    'table_name' => env('LOCAL_MAIL_TABLE_NAME', 'email_messages'),

    'route_middlewares' => [
        'web',
    ],

    'route_prefix' => env('LOCAL_MAIL_ROUTE_PREFIX', 'emails'),
    
    // Truncation settings
    'truncate' => [
        'enabled' => env('LOCAL_MAIL_TRUNCATE_ENABLED', false),
        'max_records' => env('LOCAL_MAIL_MAX_RECORDS', 1000),
        'cleanup_days' => env('LOCAL_MAIL_CLEANUP_DAYS', 30),
        'on_new_email' => env('LOCAL_MAIL_TRUNCATE_ON_NEW_EMAIL', false),
    ],
];
