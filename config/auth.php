<?php

return [
    'defaults' => [
        'guard' => env('AUTH_GUARD', 'web'),
        'passwords' => env('AUTH_PASSWORD_BROKER', 'users'),
    ],

    'guards' => [
        'web' => [
            'driver' => 'session',
            'provider' => 'users',
        ],
        'pembeli' => [
            'driver' => 'session',
            'provider' => 'pembelis',
        ],
        'penitip' => [
            'driver' => 'session',
            'provider' => 'penitips',
        ],
        'pegawai' => [
            'driver' => 'session',
            'provider' => 'pegawais',
        ],
        'organisasi' => [
            'driver' => 'session',
            'provider' => 'organisasis',
        ],
        'api' => [
            'driver' => 'sanctum',
            'provider' => 'pegawai_gudangs',
        ],
    ],

    'providers' => [
        'users' => [
            'driver' => 'eloquent',
            'model' => App\Models\User::class,
        ],

        'pembelis' => [
            'driver' => 'eloquent',
            'model' => App\Models\Pembeli::class,
        ],

        'penitips' => [
            'driver' => 'eloquent',
            'model' => App\Models\Penitip::class,
        ],

        'pegawais' => [
            'driver' => 'eloquent',
            'model' => App\Models\Pegawai::class,
        ],

        'organisasis' => [
            'driver' => 'eloquent',
            'model' => App\Models\Organisasi::class,
        ],

        'pegawai_gudangs' => [
            'driver' => 'eloquent',
            'model' => App\Models\Organisasi::class,
        ],
    ],

    'passwords' => [
        'users' => [
            'provider' => 'users',
            'table' => env('AUTH_PASSWORD_RESET_TOKEN_TABLE', 'password_reset_tokens'),
            'expire' => 60,
            'throttle' => 60,
        ],
    ],

    'password_timeout' => env('AUTH_PASSWORD_TIMEOUT', 10800),

];
