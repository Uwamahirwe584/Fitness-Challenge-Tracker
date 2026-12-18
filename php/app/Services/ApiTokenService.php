<?php

class ApiTokenService
{
    public function __construct(
        private string $secret,
        private int $ttlSeconds,
        private string $issuer
    ) {}

    public static function fromEnvironment(): self
    {
        $secret = getenv('API_SECRET');
        if ($secret === false || trim($secret) === '') {
            throw new RuntimeException('API_SECRET is not configured.');
        }
        $ttl = (int) (getenv('API_TOKEN_TTL') ?: 3600);
        if ($ttl < 300) {
            $ttl = 300;
        }
        return new self($secret, $ttl, getenv('API_ISSUER') ?: 'fitness-challenge-tracker');
    }

    public function create(array $user): string
    {
        $now = time();
        $header = ['typ' => 'JWT', 'alg' => 'HS256'];
        $payload = [
            'iss' => $this->issuer,
            'sub' => (int) $user['user_id'],
            'role' => strtoupper((string) $user['role']),
            'iat' => $now,
            'exp' => $now + $this->ttlSeconds,
            'jti' => bin2hex(random_bytes(16)),
        ];
        $head = $this->base64Url(json_encode($header, JSON_THROW_ON_ERROR));
        $body = $this->base64Url(json_encode($payload, JSON_THROW_ON_ERROR));
        $signature = $this->base64Url(hash_hmac('sha256', $head . '.' . $body, $this->secret, true));
        return $head . '.' . $body . '.' . $signature;
    }

    public function verify(string $token): array
    {
        $parts = explode('.', $token);
        if (count($parts) !== 3) {
            throw new ApiException(401, 'invalid_token', 'The bearer token is invalid.');
        }
        [$head, $body, $signature] = $parts;
        $expected = $this->base64Url(hash_hmac('sha256', $head . '.' . $body, $this->secret, true));
        if (!hash_equals($expected, $signature)) {
            throw new ApiException(401, 'invalid_token', 'The bearer token signature is invalid.');
        }

        try {
            $payload = json_decode($this->base64UrlDecode($body), true, 512, JSON_THROW_ON_ERROR);
        } catch (JsonException $e) {
            throw new ApiException(401, 'invalid_token', 'The bearer token payload is invalid.');
        }
        if (!is_array($payload)
            || ($payload['iss'] ?? null) !== $this->issuer
            || !isset($payload['sub'], $payload['role'], $payload['exp'])
            || (int) $payload['exp'] < time()) {
            throw new ApiException(401, 'invalid_token', 'The bearer token is expired or invalid.');
        }
        return $payload;
    }

    public function ttlSeconds(): int
    {
        return $this->ttlSeconds;
    }

    private function base64Url(string $value): string
    {
        return rtrim(strtr(base64_encode($value), '+/', '-_'), '=');
    }

    private function base64UrlDecode(string $value): string
    {
        $padding = strlen($value) % 4;
        if ($padding > 0) {
            $value .= str_repeat('=', 4 - $padding);
        }
        return base64_decode(strtr($value, '-_', '+/'), true) ?: '';
    }
}
