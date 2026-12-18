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

    'public_api' => [
        'weather_name' => env('SRT_PUBLIC_WEATHER_NAME', 'BMKG Prakiraan Cuaca'),
        'weather_url' => env('SRT_PUBLIC_WEATHER_URL', 'https://api.bmkg.go.id/publik/prakiraan-cuaca?adm4=32.17.07.2008'),
        'weather_source' => env('SRT_PUBLIC_WEATHER_SOURCE', 'https://data.bmkg.go.id/'),
    ],

    'geo' => [
        'rt_office_lat' => (float) env('SRT_RT_OFFICE_LAT', -6.786306),
        'rt_office_lng' => (float) env('SRT_RT_OFFICE_LNG', 106.957556),
    ],

    'sla' => [
        'target_days' => (int) env('SRT_SLA_TARGET_DAYS', 2),
        'guest_report_hours' => (int) env('SRT_GUEST_REPORT_HOURS', 24),
    ],
];
