<?php

return [
    'legacy_fcm_server_key' => env('FCM_LEGACY_SERVER_KEY'),
    'legacy_fcm_secondary_server_key' => env('FCM_LEGACY_SECONDARY_SERVER_KEY'),

    'credentials' => [
        'file' => env('FIREBASE_CREDENTIALS_PATH', storage_path('app/google-service-account.json')),
    ],
    'database' => [
        'url' => env('FIREBASE_DATABASE_URL'),
    ],
    'storage' => [
        'bucket' => env('FIREBASE_STORAGE_BUCKET'),
    ],
    'project_id' => env('FIREBASE_PROJECT_ID'),
];
