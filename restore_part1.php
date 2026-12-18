<?php

if (PHP_SAPI !== 'cli') {
    http_response_code(403);
    exit('Run this script from the command line.');
}

$view = __DIR__ . '/php/app/Views/admin/index.php';
if (!is_file($view)) {
    fwrite(STDERR, "PHP admin view is missing: {$view}\n");
    exit(1);
}
echo "PHP admin view is available and no restoration is required.\n";
