<?php

return [

    'defaults' => [
        'guard' => 'teacher',
        'passwords' => 'teachers',
    ],

    'guards' => [
        'web' => [
            'driver' => 'session',
            'provider' => 'users',
        ],

        'teacher' => [
            'driver' => 'session',
            'provider' => 'teachers', // <-- must match provider name below
        ],
    ],

    'providers' => [
        'users' => [
            'driver' => 'eloquent',
            'model' => App\Models\User::class,
        ],

        'teachers' => [ // <-- FIXED HERE (must be plural)
            'driver' => 'eloquent',
            'model' => App\Models\Teacher::class,
        ],
    ],

    'passwords' => [
        'users' => [
            'provider' => 'users',
            'table' => env('AUTH_PASSWORD_RESET_TOKEN_TABLE', 'password_reset_tokens'),
            'expire' => 60,
            'throttle' => 60,
        ],

        'teachers' => [ // <-- FIXED HERE also plural
            'provider' => 'teachers',
            'table' => 'password_reset_tokens',
            'expire' => 60,
            'throttle' => 60,
        ],
    ],

    'password_timeout' => env('AUTH_PASSWORD_TIMEOUT', 10800),

];
