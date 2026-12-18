<?php

if (PHP_SAPI !== 'cli') {
    http_response_code(403);
    exit('Run this script from the command line.');
}

$root = __DIR__ . '/php';
$iterator = new RecursiveIteratorIterator(new RecursiveDirectoryIterator($root));
$legacy = [];
foreach ($iterator as $file) {
    if (!$file->isFile() || $file->getExtension() !== 'php') {
        continue;
    }
    $content = file_get_contents($file->getPathname());
    if ($content !== false && (str_contains($content, '<%@') || str_contains($content, 'getRequestURI'))) {
        $legacy[] = $file->getPathname();
    }
}

if ($legacy) {
    echo "Legacy JSP syntax found:\n";
    foreach ($legacy as $file) {
        echo " - {$file}\n";
    }
    exit(1);
}
echo "No JSP syntax found in the PHP application.\n";
