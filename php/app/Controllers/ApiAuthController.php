<?php

class ApiAuthController extends Controller
{
    private UserModel $users;
    private ApiTokenService $tokens;

    public function __construct(private PDO $db)
    {
        $this->users = new UserModel($db);
        $this->tokens = ApiTokenService::fromEnvironment();
    }

    public function login(): void
    {
        if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
            ApiResponse::options();
            return;
        }
        try {
            if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
                throw new ApiException(405, 'method_not_allowed', 'Only POST is allowed for login.');
            }
            $body = ApiRequest::jsonBody();
            $username = $this->requiredString($body, 'username', 50);
            $password = $this->requiredString($body, 'password', 255);
            $user = $this->users->findForLogin($username);
            $valid = $user && (
                password_verify($password, (string) $user['password'])
                || hash_equals((string) $user['password'], $password)
            );
            if (!$valid) {
                throw new ApiException(401, 'invalid_credentials', 'Username or password is incorrect.');
            }
            if (password_needs_rehash((string) $user['password'], PASSWORD_DEFAULT)) {
                $this->users->updatePassword((int) $user['user_id'], $password);
            }
            ApiResponse::success($this->tokenResponse($user), 200, 'Authenticated successfully.');
        } catch (ApiException $e) {
            ApiResponse::error($e);
        } catch (Throwable $e) {
            error_log($e->__toString());
            ApiResponse::error(new ApiException(500, 'authentication_failed', 'Authentication could not be completed.'));
        }
    }

    public function register(): void
    {
        if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
            ApiResponse::options();
            return;
        }
        try {
            if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
                throw new ApiException(405, 'method_not_allowed', 'Only POST is allowed for registration.');
            }
            $body = ApiRequest::jsonBody();
            $password = $this->requiredString($body, 'password', 255);
            if (strlen($password) < 8) {
                throw new ApiException(422, 'validation_failed', 'Password must contain at least 8 characters.', [
                    'password' => 'At least 8 characters are required.',
                ]);
            }
            $data = [
                'username' => $this->requiredString($body, 'username', 50),
                'email' => $this->validEmail($body),
                'full_name' => $this->requiredString($body, 'full_name', 100),
                'password' => $password,
                'age' => $this->optionalInt($body, 'age'),
                'weight' => $this->optionalFloat($body, 'weight_kg'),
                'height' => $this->optionalFloat($body, 'height_cm'),
            ];
            $this->users->register($data);
            $user = $this->users->findForLogin($data['username']);
            if (!$user) {
                throw new RuntimeException('Registered user could not be loaded.');
            }
            ApiResponse::success($this->tokenResponse($user), 201, 'Account created successfully.');
        } catch (ApiException $e) {
            ApiResponse::error($e);
        } catch (PDOException $e) {
            error_log($e->__toString());
            if ($e->getCode() === '23000') {
                ApiResponse::error(new ApiException(409, 'duplicate_account', 'Username or email already exists.'));
            } else {
                ApiResponse::error(new ApiException(500, 'registration_failed', 'Registration could not be completed.'));
            }
        } catch (Throwable $e) {
            error_log($e->__toString());
            ApiResponse::error(new ApiException(500, 'registration_failed', 'Registration could not be completed.'));
        }
    }

    public function me(): void
    {
        if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
            ApiResponse::options();
            return;
        }
        try {
            if ($_SERVER['REQUEST_METHOD'] !== 'GET') {
                throw new ApiException(405, 'method_not_allowed', 'Only GET is allowed for the profile.');
            }
            $claims = $this->authenticate();
            $user = $this->users->findById((int) $claims['sub']);
            if (!$user) {
                throw new ApiException(401, 'invalid_token', 'The token user no longer exists.');
            }
            ApiResponse::success(['user' => $this->publicUser($user)]);
        } catch (ApiException $e) {
            ApiResponse::error($e);
        } catch (Throwable $e) {
            error_log($e->__toString());
            ApiResponse::error(new ApiException(500, 'authentication_failed', 'The authenticated user could not be loaded.'));
        }
    }

    private function authenticate(): array
    {
        $token = ApiRequest::bearerToken();
        if ($token === null) {
            throw new ApiException(401, 'authentication_required', 'A bearer token is required.');
        }
        return $this->tokens->verify($token);
    }

    private function tokenResponse(array $user): array
    {
        unset($user['password']);
        return [
            'access_token' => $this->tokens->create($user),
            'token_type' => 'Bearer',
            'expires_in' => $this->tokens->ttlSeconds(),
            'user' => $this->publicUser($user),
        ];
    }

    private function publicUser(array $user): array
    {
        unset($user['password']);
        return $user;
    }

    private function requiredString(array $body, string $key, int $max): string
    {
        $value = $body[$key] ?? null;
        if (!is_string($value) || trim($value) === '' || strlen(trim($value)) > $max) {
            throw new ApiException(422, 'validation_failed', 'Invalid input.', [
                $key => "A non-empty string of at most {$max} characters is required.",
            ]);
        }
        return trim($value);
    }

    private function validEmail(array $body): string
    {
        $email = $this->requiredString($body, 'email', 100);
        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            throw new ApiException(422, 'validation_failed', 'Invalid input.', [
                'email' => 'A valid email address is required.',
            ]);
        }
        return $email;
    }

    private function optionalInt(array $body, string $key): ?int
    {
        if (!array_key_exists($key, $body) || $body[$key] === null || $body[$key] === '') {
            return null;
        }
        $value = filter_var($body[$key], FILTER_VALIDATE_INT);
        if ($value === false || $value < 0) {
            throw new ApiException(422, 'validation_failed', 'Invalid input.', [
                $key => 'A non-negative integer is required.',
            ]);
        }
        return $value;
    }

    private function optionalFloat(array $body, string $key): ?float
    {
        if (!array_key_exists($key, $body) || $body[$key] === null || $body[$key] === '') {
            return null;
        }
        $value = filter_var($body[$key], FILTER_VALIDATE_FLOAT);
        if ($value === false || $value < 0) {
            throw new ApiException(422, 'validation_failed', 'Invalid input.', [
                $key => 'A non-negative number is required.',
            ]);
        }
        return (float) $value;
    }
}
