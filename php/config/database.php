<?php

$databaseUrl = getenv('DATABASE_URL');

if ($databaseUrl) {
    $url = parse_url($databaseUrl);

    return [
        'host' => $url['host'],
        'port' => $url['port'] ?? 3306,
        'database' => ltrim($url['path'] ?? '', '/'),
        'username' => urldecode($url['user'] ?? ''),
        'password' => urldecode($url['pass'] ?? ''),
        'charset' => 'utf8mb4',
    ];
}

return [
    'host' => getenv('DB_HOST') ?: '127.0.0.1',
    'port' => getenv('DB_PORT') ?: '3306',
    'database' => getenv('DB_NAME') ?: 'fitness_tracker_db',
    'username' => getenv('DB_USER') ?: 'root',
    'password' => getenv('DB_PASSWORD') ?: '',
    'charset' => getenv('DB_CHARSET') ?: 'utf8mb4',
];
