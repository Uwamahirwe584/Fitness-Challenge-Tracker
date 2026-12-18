<?php

class ApiRequest
{
    public static function jsonBody(): array
    {
        $contentType = strtolower(trim(explode(';', $_SERVER['CONTENT_TYPE'] ?? '')[0]));
        if ($contentType !== 'application/json') {
            throw new ApiException(415, 'unsupported_media_type', 'Content-Type must be application/json.');
        }

        $rawBody = file_get_contents('php://input');
        try {
            $decoded = json_decode($rawBody, false, 512, JSON_THROW_ON_ERROR);
        } catch (JsonException $e) {
            throw new ApiException(400, 'invalid_json', 'Request body must contain valid JSON.');
        }

        if (!is_object($decoded)) {
            throw new ApiException(400, 'invalid_json_object', 'JSON body must be an object.');
        }
        return get_object_vars($decoded);
    }

    public static function bearerToken(): ?string
    {
        $authorization = $_SERVER['HTTP_AUTHORIZATION']
            ?? $_SERVER['REDIRECT_HTTP_AUTHORIZATION']
            ?? '';
        if ($authorization === '' && function_exists('getallheaders')) {
            $headers = getallheaders();
            $authorization = $headers['Authorization'] ?? $headers['authorization'] ?? '';
        }
        if (!preg_match('/^Bearer\s+([A-Za-z0-9\-_.]+)$/i', trim($authorization), $matches)) {
            return null;
        }
        return $matches[1];
    }

    public static function queryInt(string $key): ?int
    {
        if (!array_key_exists($key, $_GET)) {
            return null;
        }
        $value = filter_var($_GET[$key], FILTER_VALIDATE_INT);
        if ($value === false || $value < 1) {
            throw new ApiException(422, 'invalid_parameter', "The {$key} parameter must be a positive integer.");
        }
        return $value;
    }
}
