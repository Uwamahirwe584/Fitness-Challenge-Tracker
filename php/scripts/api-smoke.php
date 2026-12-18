<?php

declare(strict_types=1);

if (PHP_SAPI !== 'cli') {
    http_response_code(403);
    exit('API smoke test must be run from the command line.');
}

require dirname(__DIR__) . '/config/env.php';
$app = require dirname(__DIR__) . '/config/app.php';

$username = getenv('SMOKE_USERNAME');
$password = getenv('SMOKE_PASSWORD');
if (!$username || !$password) {
    fwrite(STDERR, "Set SMOKE_USERNAME and SMOKE_PASSWORD before running the smoke test.\n");
    exit(1);
}

function request(string $method, string $url, ?array $body = null, ?string $token = null): array
{
    $headers = ['Accept: application/json'];
    if ($body !== null) {
        $headers[] = 'Content-Type: application/json';
    }
    if ($token !== null) {
        $headers[] = 'Authorization: Bearer ' . $token;
    }

    $context = stream_context_create([
        'http' => [
            'method' => $method,
            'header' => implode("\r\n", $headers),
            'content' => $body === null ? '' : json_encode($body, JSON_THROW_ON_ERROR),
            'ignore_errors' => true,
            'timeout' => 10,
        ],
    ]);
    $response = file_get_contents($url, false, $context);
    if ($response === false) {
        throw new RuntimeException("Request failed: {$method} {$url}");
    }
    preg_match('/\s(\d{3})\s/', $http_response_header[0], $matches);
    $status = isset($matches[1]) ? (int) $matches[1] : 0;
    $decoded = json_decode($response, true);
    return ['status' => $status, 'body' => $decoded ?? ['raw' => $response]];
}

function assertStatus(array $response, int $expected, string $step): void
{
    if ($response['status'] !== $expected) {
        throw new RuntimeException(
            "{$step} returned HTTP {$response['status']}: " . json_encode($response['body'])
        );
    }
}

try {
    $base = $app['api_base_url'];
    $health = request('GET', $base . '/api/health');
    assertStatus($health, 200, 'Health');
    if (($health['body']['data']['status'] ?? null) !== 'ok') {
        throw new RuntimeException('Health response did not report status ok.');
    }

    $login = request('POST', $base . '/api/auth/login', [
        'username' => $username,
        'password' => $password,
    ]);
    assertStatus($login, 200, 'Login');
    $token = $login['body']['data']['access_token'] ?? null;
    if (!$token) {
        throw new RuntimeException('Login response did not contain an access token.');
    }

    $activity = request('POST', $base . '/api/activities', [
        'activity_type' => 'DEPLOY-SMOKE-' . date('His'),
        'duration_minutes' => 5,
        'calories_burned' => 25,
        'activity_date' => date('Y-m-d'),
    ], $token);
    assertStatus($activity, 201, 'Activity create');
    $id = $activity['body']['data']['record']['activity_id'] ?? null;
    if (!$id) {
        throw new RuntimeException('Activity create response did not contain an id.');
    }

    $read = request('GET', $base . '/api/activities/' . $id, null, $token);
    assertStatus($read, 200, 'Activity read');
    $deleted = request('DELETE', $base . '/api/activities/' . $id, null, $token);
    assertStatus($deleted, 204, 'Activity delete');

    echo "DEPLOYMENT SMOKE TEST PASSED\n";
    echo "Health: {$health['body']['data']['status']}\n";
    echo "Login: authenticated\n";
    echo "CRUD: create/read/delete\n";
    echo "API base URL: {$base}\n";
} catch (Throwable $e) {
    fwrite(STDERR, "DEPLOYMENT SMOKE TEST FAILED: {$e->getMessage()}\n");
    exit(1);
}
