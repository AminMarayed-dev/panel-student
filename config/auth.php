<?php

return [

    'defaults' => [
        'guard' => 'web',      // can stay web; we’ll call auth('api') explicitly
        'passwords' => 'users',
    ],

    'guards' => [
        'web' => [
            'driver' => 'session',
            'provider' => 'users',
        ],

        // ADD or FIX this guard:
        'api' => [
            'driver' => 'jwt',          // <-- must be 'jwt'
            'provider' => 'users',
        ],
    ],

    'providers' => [
        'users' => [
            'driver' => 'eloquent',
            'model'  => App\Models\User::class,
        ],
    ],
];
