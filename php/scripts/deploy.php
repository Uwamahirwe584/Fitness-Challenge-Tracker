<?php

declare(strict_types=1);

if (PHP_SAPI !== 'cli') {
    http_response_code(403);
    exit('Deployment script must be run from the command line.');
}

require dirname(__DIR__) . '/config/env.php';

$config = require dirname(__DIR__) . '/config/database.php';
$app = require dirname(__DIR__) . '/config/app.php';

function fail(string $message): never
{
    fwrite(STDERR, "DEPLOYMENT FAILED: {$message}\n");
    exit(1);
}

function databaseName(string $name): string
{
    if (!preg_match('/^[A-Za-z0-9_]+$/', $name)) {
        fail('DB_NAME contains unsupported characters.');
    }
    return $name;
}

if ($app['environment'] === 'production'
    && (getenv('API_SECRET') === false
        || strlen((string) getenv('API_SECRET')) < 32
        || in_array(getenv('API_SECRET'), [
            'replace-with-a-long-random-secret',
            'local-test-secret-change-in-production',
        ], true))) {
    fail('Set a strong API_SECRET in the production environment.');
}

if (!extension_loaded('mysqli')) {
    fail('The mysqli PHP extension is required.');
}

mysqli_report(MYSQLI_REPORT_OFF);
$database = databaseName($config['database']);
$server = new mysqli(
    $config['host'],
    $config['username'],
    $config['password'],
    '',
    (int) $config['port']
);

if ($server->connect_error) {
    fail("Database server connection failed: {$server->connect_error}");
}

if (!$server->query(
    "CREATE DATABASE IF NOT EXISTS `{$database}` CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci"
)) {
    fail("Database creation failed: {$server->error}");
}

if (!$server->select_db($database)) {
    fail("Could not select database '{$database}'.");
}

$requiredTables = ['users', 'activities', 'goals', 'nutrition'];
$existingTables = [];
$result = $server->query('SHOW TABLES');
if ($result) {
    while ($row = $result->fetch_row()) {
        $existingTables[] = $row[0];
    }
}

$missingTables = array_diff($requiredTables, $existingTables);
if ($missingTables) {
    if ($existingTables) {
        fail('Database is partially configured. Restore or migrate the missing tables manually.');
    }

    $dump = dirname(__DIR__, 2) . DIRECTORY_SEPARATOR . 'fitness_tracker_db.sql';
    if (!is_file($dump)) {
        fail("SQL dump not found at {$dump}");
    }
    $sql = file_get_contents($dump);
    if ($sql === false) {
        fail('Could not read the SQL dump.');
    }
    if (!$server->multi_query($sql)) {
        fail("SQL import failed: {$server->error}");
    }
    do {
        if ($server->more_results()) {
            $server->next_result();
        }
    } while ($server->more_results());
    if ($server->errno) {
        fail("SQL import failed: {$server->error}");
    }
}

$result = $server->query('SHOW TABLES');
$configuredTables = [];
if ($result) {
    while ($row = $result->fetch_row()) {
        $configuredTables[] = $row[0];
    }
}
$missingTables = array_diff($requiredTables, $configuredTables);
if ($missingTables) {
    fail('Required tables are missing: ' . implode(', ', $missingTables));
}

echo "Deployment database is ready: {$database}\n";
echo 'Configured tables: ' . implode(', ', $requiredTables) . "\n";
echo "Environment: {$app['environment']}\n";
echo "API base URL: {$app['api_base_url']}\n";
