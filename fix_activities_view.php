<?php

if (PHP_SAPI !== 'cli') {
    http_response_code(403);
    exit('Run this script from the command line.');
}

$file = __DIR__ . '/php/app/Views/admin/index.php';
if (!is_file($file)) {
    fwrite(STDERR, "PHP admin view not found: {$file}\n");
    exit(1);
}
$content = file_get_contents($file);
if (str_contains($content, 'activity_id') && str_contains($content, 'duration_minutes')) {
    echo "PHP activity table fields are present.\n";
} else {
    echo "Review the PHP activity table fields in {$file}.\n";
}
