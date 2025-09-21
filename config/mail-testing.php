<?php

// Konfigurasi email untuk testing
// Untuk mengatasi error "An email must have a 'From' or a 'Sender' header"

return [
    'default' => 'log',

    'mailers' => [
        'log' => [
            'transport' => 'log',
            'channel' => 'mail',
        ],

        'array' => [
            'transport' => 'array',
        ],

        'smtp' => [
            'transport' => 'smtp',
            'host' => 'smtp.mailtrap.io',
            'port' => 2525,
            'encryption' => 'tls',
            'username' => 'your-username',
            'password' => 'your-password',
            'timeout' => null,
        ],
    ],

    'from' => [
        'address' => 'noreply@rumahsakit.com',
        'name' => 'Sistem Absensi Rumah Sakit',
    ],
];
