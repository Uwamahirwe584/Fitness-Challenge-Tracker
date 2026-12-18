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

$column = $mysqli->query("SHOW COLUMNS FROM users LIKE 'profile_photo'");
if ($column && $column->num_rows > 0) {
    echo "Column 'profile_photo' already exists.\n";
    exit;
}

if (!$mysqli->query('ALTER TABLE users ADD COLUMN profile_photo VARCHAR(255) DEFAULT NULL AFTER height_cm')) {
    fwrite(STDERR, "Failed to add profile_photo: {$mysqli->error}\n");
    exit(1);
}

echo "Column 'profile_photo' added successfully.\n";
