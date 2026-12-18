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

$sql = "ALTER TABLE goals MODIFY status ENUM('PENDING','IN_PROGRESS','COMPLETED','OVERDUE') DEFAULT 'PENDING'";
if (!$mysqli->query($sql)) {
    fwrite(STDERR, "Failed to add OVERDUE status: {$mysqli->error}\n");
    exit(1);
}

echo "OVERDUE status added successfully.\n";
