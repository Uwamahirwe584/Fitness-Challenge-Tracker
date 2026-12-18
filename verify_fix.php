<?php

if (PHP_SAPI !== 'cli') {
    http_response_code(403);
    exit('Run this script from the command line.');
}

$required = [
    __DIR__ . '/php/index.php',
    __DIR__ . '/php/app/Core/Controller.php',
    __DIR__ . '/php/app/Core/Database.php',
    __DIR__ . '/php/app/Views/admin/index.php',
    __DIR__ . '/php/app/Views/dashboard/index.php',
];

$failed = false;
foreach ($required as $file) {
    if (is_file($file)) {
        echo "OK: {$file}\n";
    } else {
        echo "MISSING: {$file}\n";
        $failed = true;
    }
}

exit($failed ? 1 : 0);
