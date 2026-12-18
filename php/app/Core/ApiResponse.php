<?php

class ApiResponse
{
    public static function success(array $data = [], int $status = 200, ?string $message = null): void
    {
        self::headers();
        http_response_code($status);
        $body = ['data' => $data];
        if ($message !== null) {
            $body['message'] = $message;
        }
        self::write($body);
    }

    public static function error(ApiException $exception): void
    {
        self::headers($exception->errorCode);
        http_response_code($exception->status);
        $error = [
            'code' => $exception->errorCode,
            'message' => $exception->getMessage(),
        ];
        if ($exception->details !== null) {
            $error['details'] = $exception->details;
        }
        self::write(['error' => $error]);
    }

    public static function noContent(): void
    {
        self::headers();
        http_response_code(204);
    }

    public static function options(): void
    {
        self::headers();
        http_response_code(204);
        header('Allow: GET, POST, PUT, PATCH, DELETE, OPTIONS');
    }

    private static function headers(?string $errorCode = null): void
    {
        header('Content-Type: application/json; charset=utf-8');
        header('Cache-Control: no-store');
        header('X-Content-Type-Options: nosniff');
        header('X-Frame-Options: DENY');
        header('Referrer-Policy: no-referrer');
        if ($errorCode === 'method_not_allowed') {
            header('Allow: GET, POST, PUT, PATCH, DELETE, OPTIONS');
        }

        $allowedOrigin = getenv('API_ALLOWED_ORIGIN') ?: '';
        $origin = $_SERVER['HTTP_ORIGIN'] ?? '';
        if ($allowedOrigin !== '' && $origin !== '' && ($allowedOrigin === '*' || $allowedOrigin === $origin)) {
            header('Access-Control-Allow-Origin: ' . $allowedOrigin);
            header('Vary: Origin');
            header('Access-Control-Allow-Headers: Authorization, Content-Type');
            header('Access-Control-Allow-Methods: GET, POST, PUT, PATCH, DELETE, OPTIONS');
        }
    }

    private static function write(array $body): void
    {
        echo json_encode($body, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_THROW_ON_ERROR);
    }
}
