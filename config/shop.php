<?php

return [
    'admin' => [
        'login' => env('GAMESHOP_ADMIN_LOGIN'),
        'password' => env('GAMESHOP_ADMIN_PASSWORD'),
        'email' => env('GAMESHOP_ADMIN_EMAIL', 'admin@local.test'),
    ],
];
