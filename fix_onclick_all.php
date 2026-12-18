<?php

if (PHP_SAPI !== 'cli') {
    http_response_code(403);
    exit('Run this script from the command line.');
}

$root = __DIR__ . '/php';
$iterator = new RecursiveIteratorIterator(new RecursiveDirectoryIterator($root));
$found = false;
foreach ($iterator as $file) {
    if (!$file->isFile() || $file->getExtension() !== 'php') {
        continue;
    }
    $content = file_get_contents($file->getPathname());
    if ($content !== false && str_contains($content, 'openEdit') && str_contains($content, '.replace(')) {
        echo "Review legacy replace-based onclick code in {$file->getPathname()}\n";
        $found = true;
    }
}
echo $found ? "Legacy onclick checks found items to review.\n" : "No legacy JavaScript edit handlers found.\n";
