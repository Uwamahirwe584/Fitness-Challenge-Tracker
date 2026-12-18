<?php

declare(strict_types=1);

$requestPath = parse_url(
    $_SERVER['REQUEST_URI'] ?? '/',
    PHP_URL_PATH
) ?: '/';

$route = trim($requestPath, '/');

if (preg_match(
    '#^api/(activities|goals|nutrition|users)/([0-9]+)$#',
    $route,
    $matches
)) {
    $_GET['route'] = 'api/' . $matches[1];
    $_GET['id'] = (int) $matches[2];
} elseif (str_starts_with($route, 'api/')) {
    $_GET['route'] = $route;
}

require dirname(__DIR__) . '/index.php';
