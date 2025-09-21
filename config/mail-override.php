<?php

// Override konfigurasi email untuk mengatasi error "An email must have a 'From' or a 'Sender' header"
// File ini akan dipakai untuk memastikan email selalu memiliki header From

return [
    'default' => 'log', // Gunakan log untuk testing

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
            'host' => 'localhost',
            'port' => 25,
            'encryption' => null,
            'username' => null,
            'password' => null,
            'timeout' => null,
        ],
    ],

    // PENTING: Ini akan memperbaiki error
    'from' => [
        'address' => 'admin@rumahsakit.local',
        'name' => 'Sistem Absensi Rumah Sakit',
    ],

    'reply_to' => [
        'address' => 'admin@rumahsakit.local',
        'name' => 'Sistem Absensi Rumah Sakit',
    ],
];
