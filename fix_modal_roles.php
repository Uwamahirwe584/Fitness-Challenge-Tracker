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

$validRoles = ['USER', 'MANAGER', 'ADMIN'];
foreach ($validRoles as $role) {
    if (!str_contains($content, $role)) {
        echo "Role {$role} is not represented in the admin view.\n";
    }
}
echo "PHP role modal check completed.\n";
