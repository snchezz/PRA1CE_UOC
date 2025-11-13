<?php

return [
    'default' => env('FILESYSTEM_DISK', 'public'),

    'disks' => [
        'public' => [
            'driver' => 'local',
            'root' => public_path('storage'),
            'url' => env('APP_URL').'/storage',
            'visibility' => 'public',
        ],
    ],
];
