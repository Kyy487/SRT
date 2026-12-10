<?php

return [
    'rt' => env('SRT_RT', '01'),
    'rw' => env('SRT_RW', '10'),
    'kelurahan' => env('SRT_KELURAHAN', 'Kelurahan'),
    'kecamatan' => env('SRT_KECAMATAN', 'Kecamatan'),
    'city' => env('SRT_CITY', 'Kota'),

    'dues' => [
        'amounts' => [
            'sampah' => [
                'mingguan' => (int) env('SRT_DUES_SAMPAH_MINGGUAN', 12500),
                'bulanan' => (int) env('SRT_DUES_SAMPAH_BULANAN', 50000),
            ],
            'kas' => [
                'mingguan' => (int) env('SRT_DUES_KAS_MINGGUAN', 5000),
                'bulanan' => (int) env('SRT_DUES_KAS_BULANAN', 20000),
            ],
        ],
    ],

    'backup' => [
        'keep' => (int) env('SRT_BACKUP_KEEP', 7),
        'mysqldump' => env('SRT_MYSQLDUMP_PATH', 'mysqldump'),
    ],

    'identity_hash_key' => env('SRT_IDENTITY_HASH_KEY'),
];
