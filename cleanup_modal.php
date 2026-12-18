<?php

if (PHP_SAPI !== 'cli') {
    http_response_code(403);
    exit('Run this script from the command line.');
}

$file = __DIR__ . '/php/app/Views/admin/index.php';
$content = file_get_contents($file);
if ($content === false) {
    fwrite(STDERR, "Could not read {$file}\n");
    exit(1);
}

$old = ['<option value="MANAGER">MANAGER</option><option value="MANAGER">MANAGER</option>',
        '<option value="USER">USER</option><option value="USER">USER</option>'];
$new = ['<option value="MANAGER">MANAGER</option>', '<option value="USER">USER</option>'];
$content = str_replace($old, $new, $content);
file_put_contents($file, $content);
echo "PHP modal role options cleaned.\n";
