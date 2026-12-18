<?php

if (PHP_SAPI !== 'cli') {
    http_response_code(403);
    exit('Run this script from the command line.');
}

$file = __DIR__ . '/php/app/Views/admin/index.php';
$content = file_get_contents($file);
if ($content === false) {
    fwrite(STDERR, "Could not read PHP admin view.\n");
    exit(1);
}

foreach (['Username', 'Email', 'Role'] as $header) {
    if (!str_contains($content, $header)) {
        echo "Missing expected user column label: {$header}\n";
    }
}
echo "PHP users table header check completed.\n";
