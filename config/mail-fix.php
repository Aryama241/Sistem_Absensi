<?php

// Solusi untuk error "An email must have a 'From' or a 'Sender' header"
// File ini berisi konfigurasi email yang sudah diperbaiki

return [
    'default' => env('MAIL_MAILER', 'log'),

    'mailers' => [
        'smtp' => [
            'transport' => 'smtp',
            'host' => env('MAIL_HOST', 'smtp.mailtrap.io'),
            'port' => env('MAIL_PORT', 2525),
            'encryption' => env('MAIL_ENCRYPTION', 'tls'),
            'username' => env('MAIL_USERNAME'),
            'password' => env('MAIL_PASSWORD'),
            'timeout' => null,
            'auth_mode' => null,
        ],

        'log' => [
            'transport' => 'log',
            'channel' => 'mail',
        ],

        'array' => [
            'transport' => 'array',
        ],
    ],

    // PENTING: Ini adalah bagian yang memperbaiki error
    'from' => [
        'address' => 'noreply@rumahsakit.com',
        'name' => 'Sistem Absensi Rumah Sakit',
    ],

    'reply_to' => [
        'address' => 'noreply@rumahsakit.com',
        'name' => 'Sistem Absensi Rumah Sakit',
    ],

    'markdown' => [
        'theme' => 'default',
        'paths' => [
            resource_path('views/vendor/mail'),
        ],
    ],
];
