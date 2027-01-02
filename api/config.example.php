<?php

return [
    'database' => [
        'host' => 'localhost',
        'user' => 'CHANGE_ME',
        'password' => 'CHANGE_ME',
        'name' => 'CHANGE_ME',
        'port' => 3306,
    ],
    'base_path' => '/api',
    'rate_limit_key' => 'REPLACE_WITH_A_RANDOM_SECRET',
    'allowed_origins' => [
        'https://stiky-ai.github.io',
        'http://localhost:5173',
        'http://127.0.0.1:5173',
        'http://127.0.0.1:18762',
        'http://localhost:18762',
        'null',
    ],
    'enable_public_stiky_access' => false,
    'public_username' => 'Stiky',
    'admin_usernames' => ['Stiky'],
];
