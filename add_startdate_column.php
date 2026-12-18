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

$column = $mysqli->query("SHOW COLUMNS FROM goals LIKE 'startdate'");
if ($column && $column->num_rows > 0) {
    echo "Column 'startdate' already exists.\n";
    exit;
}

if (!$mysqli->query('ALTER TABLE goals ADD COLUMN startdate DATE AFTER current_value')) {
    fwrite(STDERR, "Failed to add startdate: {$mysqli->error}\n");
    exit(1);
}

echo "Column 'startdate' added successfully.\n";
