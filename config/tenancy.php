<?php
return [
    'base_domain' => env('TENANCY_BASE_DOMAIN', 'localhost'),
    'database_prefix' => env('TENANCY_DATABASE_PREFIX', 'tenant_'),
    'database' => [
        'host' => env('TENANCY_DB_HOST', env('DB_HOST', '127.0.0.1')),
        'port' => env('TENANCY_DB_PORT', env('DB_PORT', 3306)),
        'username' => env('TENANCY_DB_USERNAME', env('DB_USERNAME')),
        'password' => env('TENANCY_DB_PASSWORD', env('DB_PASSWORD')),
    ],
    'test_otp' => [
        'enabled' => env('TEST_OTP_ENABLED', false),
        'code' => env('TEST_OTP_CODE', '12345'),
    ],
];
