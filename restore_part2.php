<?php

if (PHP_SAPI !== 'cli') {
    http_response_code(403);
    exit('Run this script from the command line.');
}

$view = __DIR__ . '/php/app/Views/dashboard/index.php';
if (!is_file($view)) {
    fwrite(STDERR, "PHP dashboard view is missing: {$view}\n");
    exit(1);
}
echo "PHP dashboard view is available and no restoration is required.\n";
