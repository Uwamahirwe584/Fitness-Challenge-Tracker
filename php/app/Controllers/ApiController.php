<?php

class ApiController extends Controller
{
    private UserModel $users;
    private GoalModel $goals;
    private ActivityModel $activities;
    private NutritionModel $nutrition;
    private ProgressService $progress;
    private ApiTokenService $tokens;

    public function __construct(private PDO $db)
    {
        $this->users = new UserModel($db);
        $this->goals = new GoalModel($db);
        $this->activities = new ActivityModel($db);
        $this->nutrition = new NutritionModel($db);
        $this->progress = new ProgressService($this->goals, $this->activities, $this->nutrition);
        $this->tokens = ApiTokenService::fromEnvironment();
    }

    public function resource(string $resource): void
    {
        if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
            ApiResponse::options();
            return;
        }

        try {
            $claims = $this->authenticate();
            $role = strtoupper((string) $claims['role']);
            $userId = (int) $claims['sub'];
            $id = ApiRequest::queryInt('id');

            if ($resource === 'users') {
                if ($role !== 'ADMIN') {
                    throw new ApiException(403, 'forbidden', 'Only administrators can manage users.');
                }
                $this->handleUsers($id);
                return;
            }

            $model = match ($resource) {
                'activities' => $this->activities,
                'goals' => $this->goals,
                'nutrition' => $this->nutrition,
                default => null,
            };
            if (!$model) {
                throw new ApiException(404, 'resource_not_found', 'The requested API resource does not exist.');
            }

            $targetUserId = $this->targetUserId($role, $userId);
            $this->handleResource($resource, $model, $id, $targetUserId, $role);
        } catch (ApiException $e) {
            ApiResponse::error($e);
        } catch (Throwable $e) {
            error_log($e->__toString());
            ApiResponse::error(new ApiException(500, 'internal_error', 'The request could not be completed.'));
        }
    }

    public function me(): void
    {
        try {
            $claims = $this->authenticate();
            $user = $this->users->findById((int) $claims['sub']);
            if (!$user) {
                throw new ApiException(401, 'invalid_token', 'The token user no longer exists.');
            }
            unset($user['password']);
            ApiResponse::success(['user' => $user]);
        } catch (ApiException $e) {
            ApiResponse::error($e);
        } catch (Throwable $e) {
            error_log($e->__toString());
            ApiResponse::error(new ApiException(500, 'internal_error', 'The authenticated user could not be loaded.'));
        }
    }

    private function authenticate(): array
    {
        $token = ApiRequest::bearerToken();
        if ($token === null) {
            throw new ApiException(401, 'authentication_required', 'A bearer token is required.');
        }
        $claims = $this->tokens->verify($token);
        $user = $this->users->findById((int) $claims['sub']);
        if (!$user || strtoupper((string) $user['role']) !== (string) $claims['role']) {
            throw new ApiException(401, 'invalid_token', 'The bearer token is no longer valid.');
        }
        return $claims;
    }

    private function targetUserId(string $role, int $actorUserId): ?int
    {
        if (!in_array($role, ['ADMIN', 'MANAGER'], true)) {
            return $actorUserId;
        }
        if (!array_key_exists('user_id', $_GET)) {
            return null;
        }
        $value = filter_var($_GET['user_id'], FILTER_VALIDATE_INT);
        if ($value === false || $value < 1) {
            throw new ApiException(422, 'invalid_parameter', 'The user_id parameter must be a positive integer.');
        }
        return $value;
    }

    private function handleResource(string $resource, object $model, ?int $id, ?int $targetUserId, string $role): void
    {
        $method = $_SERVER['REQUEST_METHOD'] ?? 'GET';
        if (!in_array($method, ['GET', 'POST', 'PUT', 'PATCH', 'DELETE'], true)) {
            throw new ApiException(405, 'method_not_allowed', 'The HTTP method is not allowed.');
        }

        if ($method === 'GET') {
            if ($id !== null) {
                $record = $this->findRecord($resource, $model, $id, $targetUserId);
                if (!$record) {
                    throw new ApiException(404, 'record_not_found', 'The requested record does not exist.');
                }
                ApiResponse::success(['record' => $record]);
                return;
            }
            $records = $targetUserId === null
                ? $model->all()
                : $model->forUser($targetUserId);
            ApiResponse::success(['records' => $records, 'count' => count($records)]);
            return;
        }

        if ($method === 'DELETE') {
            if ($id === null) {
                throw new ApiException(422, 'validation_failed', 'A valid id is required.');
            }
            $record = $this->findRecord($resource, $model, $id, $targetUserId);
            if (!$record) {
                throw new ApiException(404, 'record_not_found', 'The requested record does not exist.');
            }
            $model->delete($id, $targetUserId);
            $this->recalculate($resource, (int) $record['user_id']);
            ApiResponse::noContent();
            return;
        }

        if ($method !== 'POST' && $id === null) {
            throw new ApiException(422, 'validation_failed', 'A valid id is required for updates.');
        }
        $body = ApiRequest::jsonBody();
        $partial = $method === 'PATCH';
        $this->validateResource($resource, $body, $partial);

        if ($method === 'POST') {
            $actorUserId = $targetUserId ?? (int) $this->authenticate()['sub'];
            if (in_array($role, ['ADMIN', 'MANAGER'], true)
                && array_key_exists('user_id', $body)) {
                $actorUserId = filter_var($body['user_id'], FILTER_VALIDATE_INT);
                if ($actorUserId === false || $actorUserId < 1) {
                    throw new ApiException(422, 'validation_failed', 'user_id must be a positive integer.');
                }
            }
            $payload = $this->payload($resource, $body, $actorUserId);
            $model->add($payload);
            $newId = (int) $this->db->lastInsertId();
            $record = $this->findRecord($resource, $model, $newId, $actorUserId);
            $this->recalculate($resource, $actorUserId);
            ApiResponse::success(['record' => $record], 201, 'Record created.');
            return;
        }

        $existing = $this->findRecord($resource, $model, $id, $targetUserId);
        if (!$existing) {
            throw new ApiException(404, 'record_not_found', 'The requested record does not exist.');
        }
        $merged = array_merge($existing, $body);
        $payload = $this->payload($resource, $merged, (int) $existing['user_id']);
        $model->update($id, $payload, $targetUserId);
        $this->recalculate($resource, (int) $existing['user_id']);
        $updated = $this->findRecord($resource, $model, $id, $targetUserId);
        ApiResponse::success(['record' => $updated], 200, 'Record updated.');
    }

    private function handleUsers(?int $id): void
    {
        $method = $_SERVER['REQUEST_METHOD'] ?? 'GET';
        if (!in_array($method, ['GET', 'POST', 'PUT', 'PATCH', 'DELETE'], true)) {
            throw new ApiException(405, 'method_not_allowed', 'The HTTP method is not allowed.');
        }
        if ($method === 'GET') {
            if ($id !== null) {
                $user = $this->users->findById($id);
                if (!$user) {
                    throw new ApiException(404, 'user_not_found', 'The requested user does not exist.');
                }
                unset($user['password']);
                ApiResponse::success(['user' => $user]);
                return;
            }
            $users = array_map(static function (array $user): array {
                unset($user['password']);
                return $user;
            }, $this->users->all());
            ApiResponse::success(['users' => $users, 'count' => count($users)]);
            return;
        }
        if ($method === 'DELETE') {
            if ($id === null) {
                throw new ApiException(422, 'validation_failed', 'A valid id is required.');
            }
            $claims = $this->authenticate();
            if ($id === (int) $claims['sub']) {
                throw new ApiException(403, 'forbidden', 'You cannot delete your own account.');
            }
            if (!$this->users->findById($id)) {
                throw new ApiException(404, 'user_not_found', 'The requested user does not exist.');
            }
            $this->users->delete($id);
            ApiResponse::noContent();
            return;
        }
        if ($method !== 'POST' && $id === null) {
            throw new ApiException(422, 'validation_failed', 'A valid id is required for updates.');
        }

        $body = ApiRequest::jsonBody();
        $partial = $method === 'PATCH';
        $this->validateUser($body, $partial);
        if ($method === 'POST') {
            try {
                $this->users->addByManager($this->userPayload($body));
            } catch (PDOException $e) {
                error_log($e->__toString());
                if ($e->getCode() === '23000') {
                    throw new ApiException(409, 'duplicate_account', 'Username or email already exists.');
                }
                throw $e;
            }
            $newId = (int) $this->db->lastInsertId();
            $user = $this->users->findById($newId);
            unset($user['password']);
            ApiResponse::success(['user' => $user], 201, 'User created.');
            return;
        }

        $existing = $this->users->findById($id);
        if (!$existing) {
            throw new ApiException(404, 'user_not_found', 'The requested user does not exist.');
        }
        $merged = array_merge($existing, $body);
        try {
            $this->users->updateByManager($id, $this->userPayload($merged));
        } catch (PDOException $e) {
            error_log($e->__toString());
            if ($e->getCode() === '23000') {
                throw new ApiException(409, 'duplicate_account', 'Username or email already exists.');
            }
            throw $e;
        }
        if (isset($body['password'])) {
            $this->users->updatePassword($id, $body['password']);
        }
        $updated = $this->users->findById($id);
        unset($updated['password']);
        ApiResponse::success(['user' => $updated], 200, 'User updated.');
    }

    private function findRecord(string $resource, object $model, int $id, ?int $targetUserId): ?array
    {
        if ($targetUserId === null) {
            return $model->findById($id);
        }
        return $model->findForUser($id, $targetUserId);
    }

    private function payload(string $resource, array $body, int $userId): array
    {
        if ($resource === 'activities') {
            return [
                'user_id' => $userId,
                'type' => trim((string) $body['activity_type']),
                'duration' => (int) $body['duration_minutes'],
                'calories' => (int) $body['calories_burned'],
                'date' => $body['activity_date'],
            ];
        }
        if ($resource === 'nutrition') {
            return [
                'user_id' => $userId,
                'food' => trim((string) $body['food_item']),
                'calories' => (int) $body['calories_consumed'],
                'date' => $body['log_date'],
            ];
        }
        return [
            'user_id' => $userId,
            'title' => trim((string) $body['title']),
            'description' => trim((string) ($body['description'] ?? '')),
            'target' => (float) $body['target_value'],
            'startdate' => $body['startdate'],
            'deadline' => $body['deadline'],
            'status' => $body['status'] ?? 'PENDING',
        ];
    }

    private function validateResource(string $resource, array $body, bool $partial): void
    {
        $errors = [];
        $required = static function (string $key) use ($body): bool {
            return array_key_exists($key, $body) && is_string($body[$key]) && trim($body[$key]) !== '';
        };
        $validDate = static function ($value): bool {
            if (!is_string($value) || !preg_match('/^\d{4}-\d{2}-\d{2}$/', $value)) {
                return false;
            }
            [$year, $month, $day] = array_map('intval', explode('-', $value));
            return checkdate($month, $day, $year);
        };
        $validInt = static fn ($value): bool => filter_var($value, FILTER_VALIDATE_INT) !== false && (int) $value >= 0;

        if ($resource === 'activities') {
            $fields = ['activity_type', 'duration_minutes', 'calories_burned', 'activity_date'];
            foreach ($fields as $field) {
                if (!$partial && !array_key_exists($field, $body)) {
                    $errors[$field] = 'This field is required.';
                }
            }
            if (array_key_exists('activity_type', $body)
                && (!$required('activity_type') || strlen(trim($body['activity_type'])) > 50)) {
                $errors['activity_type'] = 'A non-empty string of at most 50 characters is required.';
            }
            foreach (['duration_minutes', 'calories_burned'] as $field) {
                if (array_key_exists($field, $body) && !$validInt($body[$field])) {
                    $errors[$field] = 'A non-negative integer is required.';
                }
            }
            if (array_key_exists('activity_date', $body) && !$validDate($body['activity_date'])) {
                $errors['activity_date'] = 'A valid YYYY-MM-DD date is required.';
            }
        } elseif ($resource === 'nutrition') {
            $fields = ['food_item', 'calories_consumed', 'log_date'];
            foreach ($fields as $field) {
                if (!$partial && !array_key_exists($field, $body)) {
                    $errors[$field] = 'This field is required.';
                }
            }
            if (array_key_exists('food_item', $body)
                && (!$required('food_item') || strlen(trim($body['food_item'])) > 100)) {
                $errors['food_item'] = 'A non-empty string of at most 100 characters is required.';
            }
            if (array_key_exists('calories_consumed', $body) && !$validInt($body['calories_consumed'])) {
                $errors['calories_consumed'] = 'A non-negative integer is required.';
            }
            if (array_key_exists('log_date', $body) && !$validDate($body['log_date'])) {
                $errors['log_date'] = 'A valid YYYY-MM-DD date is required.';
            }
        } else {
            $fields = ['title', 'target_value', 'startdate', 'deadline'];
            foreach ($fields as $field) {
                if (!$partial && !array_key_exists($field, $body)) {
                    $errors[$field] = 'This field is required.';
                }
            }
            if (array_key_exists('title', $body)
                && (!$required('title') || strlen(trim($body['title'])) > 100)) {
                $errors['title'] = 'A non-empty string of at most 100 characters is required.';
            }
            if (array_key_exists('target_value', $body)
                && (!is_numeric($body['target_value']) || (float) $body['target_value'] <= 0)) {
                $errors['target_value'] = 'A positive number is required.';
            }
            foreach (['startdate', 'deadline'] as $field) {
                if (array_key_exists($field, $body) && !$validDate($body[$field])) {
                    $errors[$field] = 'A valid YYYY-MM-DD date is required.';
                }
            }
            if (array_key_exists('status', $body)
                && !in_array($body['status'], ['PENDING', 'IN_PROGRESS', 'COMPLETED'], true)) {
                $errors['status'] = 'Status must be PENDING, IN_PROGRESS, or COMPLETED.';
            }
        }

        if ($errors) {
            throw new ApiException(422, 'validation_failed', 'One or more fields are invalid.', $errors);
        }
    }

    private function validateUser(array $body, bool $partial): void
    {
        $errors = [];
        $required = ['username', 'email', 'full_name', 'role'];
        if (!$partial) {
            foreach ($required as $field) {
                if (!array_key_exists($field, $body)) {
                    $errors[$field] = 'This field is required.';
                }
            }
            if (!array_key_exists('password', $body)) {
                $errors['password'] = 'This field is required.';
            }
        }
        if (array_key_exists('username', $body)
            && (!is_string($body['username']) || trim($body['username']) === '' || strlen($body['username']) > 50)) {
            $errors['username'] = 'A non-empty username of at most 50 characters is required.';
        }
        if (array_key_exists('email', $body)
            && (!is_string($body['email']) || filter_var($body['email'], FILTER_VALIDATE_EMAIL) === false)) {
            $errors['email'] = 'A valid email address is required.';
        }
        if (array_key_exists('full_name', $body)
            && (!is_string($body['full_name']) || trim($body['full_name']) === ''
                || strlen($body['full_name']) > 100)) {
            $errors['full_name'] = 'A non-empty full name of at most 100 characters is required.';
        }
        if (array_key_exists('role', $body)
            && !in_array($body['role'], ['USER', 'MANAGER', 'ADMIN'], true)) {
            $errors['role'] = 'Role must be USER, MANAGER, or ADMIN.';
        }
        if (array_key_exists('password', $body)
            && (!is_string($body['password']) || strlen($body['password']) < 8)) {
            $errors['password'] = 'Password must contain at least 8 characters.';
        }
        foreach (['age'] as $field) {
            if (array_key_exists($field, $body)
                && (filter_var($body[$field], FILTER_VALIDATE_INT) === false
                    || (int) $body[$field] < 0)) {
                $errors[$field] = 'A non-negative integer is required.';
            }
        }
        foreach (['weight_kg', 'height_cm'] as $field) {
            if (array_key_exists($field, $body)
                && (filter_var($body[$field], FILTER_VALIDATE_FLOAT) === false
                    || (float) $body[$field] < 0)) {
                $errors[$field] = 'A non-negative number is required.';
            }
        }
        if ($errors) {
            throw new ApiException(422, 'validation_failed', 'One or more fields are invalid.', $errors);
        }
    }

    private function userPayload(array $body): array
    {
        return [
            'username' => trim((string) $body['username']),
            'password' => $body['password'] ?? '',
            'email' => trim((string) $body['email']),
            'full_name' => trim((string) $body['full_name']),
            'role' => strtoupper((string) $body['role']),
            'age' => $body['age'] ?? null,
            'weight' => $body['weight_kg'] ?? null,
            'height' => $body['height_cm'] ?? null,
        ];
    }

    private function recalculate(string $resource, int $userId): void
    {
        if ($resource === 'activities' || $resource === 'nutrition' || $resource === 'goals') {
            $this->progress->recalculate($userId);
        }
    }
}
