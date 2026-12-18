<?php

if (PHP_SAPI !== 'cli') {
    http_response_code(403);
    exit('Run this script from the command line.');
}

$mysqli = new mysqli('127.0.0.1', 'root', '', 'fitness_tracker_db');
if ($mysqli->connect_error) {
    fwrite(STDERR, "Database connection failed: {$mysqli->connect_error}\n");
    exit(1);
}

$result = $mysqli->query("SHOW COLUMNS FROM users LIKE 'role'");
$column = $result ? $result->fetch_assoc() : null;
if ($column && str_contains(strtoupper((string) $column['Type']), 'MANAGER')) {
    echo "The users.role column already supports MANAGER.\n";
} else {
    echo "Update the users.role enum to include USER, MANAGER, and ADMIN.\n";
}
