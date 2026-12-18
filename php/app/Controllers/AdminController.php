<?php

class AdminController extends Controller
{
    private UserModel $users;
    private GoalModel $goals;
    private ActivityModel $activities;
    private NutritionModel $nutrition;
    private ProgressService $progress;
    private ProfilePhotoService $profilePhotos;

    public function __construct(private PDO $db)
    {
        $this->users = new UserModel($db);
        $this->goals = new GoalModel($db);
        $this->activities = new ActivityModel($db);
        $this->nutrition = new NutritionModel($db);
        $this->progress = new ProgressService($this->goals, $this->activities, $this->nutrition);
        $this->profilePhotos = new ProfilePhotoService();
    }

    public function index(): void
    {
        $user = $this->requireRole(['ADMIN']);
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $this->handleAction($user, false);
            return;
        }
        $this->render($user, 'admin');
    }

    public function manager(): void
    {
        $user = $this->requireRole(['MANAGER', 'ADMIN']);
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $this->handleAction($user, true);
            return;
        }
        $this->render($user, 'manager');
    }

    private function render(array $user, string $route): void
    {
        $view = $_GET['view'] ?? 'dashboard';
        $allowedViews = ['dashboard', 'users', 'goals', 'activities', 'nutrition', 'settings'];
        if (!in_array($view, $allowedViews, true)) {
            $view = 'dashboard';
        }

        $flash = $_SESSION['admin_flash'] ?? null;
        unset($_SESSION['admin_flash']);
        $users = $this->users->all();
        $data = [
            'user' => $user,
            'route' => $route,
            'view' => $view,
            'users' => $users,
            'goals' => $this->goals->all(),
            'activities' => $this->activities->all(),
            'nutritionList' => $this->nutrition->all(),
            'totalUsers' => count($users),
            'totalGoals' => $this->goals->count(),
            'totalActivities' => $this->activities->count(),
            'totalNutrition' => $this->nutrition->count(),
            'flash' => $flash,
        ];
        $this->view('admin/index', $data);
    }

    private function handleAction(array $actor, bool $managerRoute): void
    {
        $route = $managerRoute ? 'manager' : 'admin';
        $view = $this->input('redirectView', 'dashboard');
        if (!in_array($view, ['dashboard', 'users', 'goals', 'activities', 'nutrition', 'settings'], true)) {
            $view = 'dashboard';
        }
        $isManager = strtoupper($actor['role']) === 'MANAGER';

        try {
            $action = $this->input('action', '');
            switch ($action) {
                case 'addUser':
                    if ($isManager) {
                        throw new InvalidArgumentException('Managers cannot add new users.');
                    }
                    $role = strtoupper($this->input('role', 'USER'));
                    $this->assertRole($role);
                    $password = $this->input('password', '');
                    if (strlen($password) < 8) {
                        throw new InvalidArgumentException('Password must contain at least 8 characters.');
                    }
                    $this->users->addByManager($this->userInput($password, $role));
                    break;

                case 'editUser':
                    $id = $this->positiveId('userId');
                    $target = $this->users->findById($id);
                    if (!$target || ($isManager && strtoupper($target['role']) !== 'USER')) {
                        throw new InvalidArgumentException('That user cannot be edited with your role.');
                    }
                    $role = strtoupper($this->input('role', 'USER'));
                    if ($isManager) {
                        $role = 'USER';
                    }
                    $this->assertRole($role);
                    $this->users->updateByManager($id, $this->userInput(null, $role));
                    break;

                case 'deleteUser':
                    $id = $this->positiveId('id');
                    $target = $this->users->findById($id);
                    if (!$target || $id === (int) $actor['user_id']
                        || ($isManager && strtoupper($target['role']) !== 'USER')) {
                        throw new InvalidArgumentException('That user cannot be deleted with your role.');
                    }
                    $this->users->delete($id);
                    break;

                case 'addGoal':
                    $this->goals->add([
                        'user_id' => $this->positiveId('userId'),
                        'title' => $this->requiredText('title'),
                        'description' => $this->input('description', ''),
                        'target' => $this->positiveNumber('targetValue'),
                        'startdate' => $this->validDate('startDate'),
                        'deadline' => $this->validDate('deadline'),
                    ]);
                    $this->progress->recalculate((int) $this->input('userId'));
                    break;

                case 'editGoal':
                    $id = $this->positiveId('goalId');
                    $goal = $this->findById($this->goals->all(), 'goal_id', $id);
                    if (!$goal) {
                        throw new InvalidArgumentException('Goal not found.');
                    }
                    $this->goals->update($id, [
                        'title' => $this->requiredText('title'),
                        'description' => $this->input('description', ''),
                        'target' => $this->positiveNumber('targetValue'),
                        'startdate' => $this->validDate('startDate'),
                        'deadline' => $this->validDate('deadline'),
                        'status' => $this->validStatus(),
                    ]);
                    $this->progress->recalculate((int) $goal['user_id']);
                    break;

                case 'deleteGoal':
                    $id = $this->positiveId('id');
                    $goal = $this->findById($this->goals->all(), 'goal_id', $id);
                    if (!$goal) {
                        throw new InvalidArgumentException('Goal not found.');
                    }
                    $this->goals->delete($id);
                    $this->progress->recalculate((int) $goal['user_id']);
                    break;

                case 'addActivity':
                    $userId = $this->positiveId('userId');
                    $this->activities->add($this->activityInput($userId));
                    $this->progress->recalculate($userId);
                    break;

                case 'editActivity':
                    $id = $this->positiveId('activityId');
                    $activity = $this->findById($this->activities->all(), 'activity_id', $id);
                    if (!$activity) {
                        throw new InvalidArgumentException('Activity not found.');
                    }
                    $this->activities->update($id, $this->activityInput((int) $activity['user_id']));
                    $this->progress->recalculate((int) $activity['user_id']);
                    break;

                case 'deleteActivity':
                    if ($isManager) {
                        throw new InvalidArgumentException('Managers cannot delete activities.');
                    }
                    $id = $this->positiveId('id');
                    $activity = $this->findById($this->activities->all(), 'activity_id', $id);
                    if (!$activity) {
                        throw new InvalidArgumentException('Activity not found.');
                    }
                    $this->activities->delete($id);
                    $this->progress->recalculate((int) $activity['user_id']);
                    break;

                case 'addNutrition':
                    $userId = $this->positiveId('userId');
                    $this->nutrition->add($this->nutritionInput($userId));
                    $this->progress->recalculate($userId);
                    break;

                case 'editNutrition':
                    $id = $this->positiveId('logId');
                    $nutrition = $this->findById($this->nutrition->all(), 'log_id', $id);
                    if (!$nutrition) {
                        throw new InvalidArgumentException('Nutrition record not found.');
                    }
                    $this->nutrition->update($id, $this->nutritionInput((int) $nutrition['user_id']));
                    $this->progress->recalculate((int) $nutrition['user_id']);
                    break;

                case 'deleteNutrition':
                    if ($isManager) {
                        throw new InvalidArgumentException('Managers cannot delete nutrition records.');
                    }
                    $id = $this->positiveId('id');
                    $nutrition = $this->findById($this->nutrition->all(), 'log_id', $id);
                    if (!$nutrition) {
                        throw new InvalidArgumentException('Nutrition record not found.');
                    }
                    $this->nutrition->delete($id);
                    $this->progress->recalculate((int) $nutrition['user_id']);
                    break;

                case 'updateProfile':
                    $profile = $this->users->findById((int) $actor['user_id']);
                    if (!$profile) {
                        throw new RuntimeException('Signed-in user record was not found.');
                    }
                    $profile['full_name'] = $this->requiredText('fullName');
                    $profile['email'] = $this->validEmail();
                    $this->users->updateProfile($profile);
                    $_SESSION['user'] = $this->users->findById((int) $actor['user_id']);
                    break;

                case 'uploadPhoto':
                    $photo = $this->profilePhotos->store($_FILES['profilePhoto'] ?? []);
                    if (!$this->users->updateProfilePhoto((int) $actor['user_id'], $photo)) {
                        $this->profilePhotos->delete($photo);
                        throw new RuntimeException('Profile photo could not be saved.');
                    }
                    $this->profilePhotos->delete($actor['profile_photo'] ?? null);
                    $_SESSION['user'] = $this->users->findById((int) $actor['user_id']);
                    break;

                case 'changePassword':
                    $current = $this->input('currentPassword', '');
                    $new = $this->input('newPassword', '');
                    if (!$this->passwordMatches($actor, $current)) {
                        throw new InvalidArgumentException('Current password is incorrect.');
                    }
                    if (strlen($new) < 8 || $new !== $this->input('confirmPassword', null)) {
                        throw new InvalidArgumentException('New passwords must match and contain at least 8 characters.');
                    }
                    $this->users->updatePassword((int) $actor['user_id'], $new);
                    break;

                default:
                    throw new InvalidArgumentException('Unknown management action.');
            }
            $_SESSION['admin_flash'] = ['type' => 'success', 'message' => 'Changes saved successfully.'];
        } catch (InvalidArgumentException $e) {
            $_SESSION['admin_flash'] = ['type' => 'danger', 'message' => $e->getMessage()];
        } catch (PDOException $e) {
            error_log($e->__toString());
            $_SESSION['admin_flash'] = [
                'type' => 'danger',
                'message' => 'Could not save changes. Check for duplicate usernames/emails and valid values.',
            ];
        } catch (Throwable $e) {
            error_log($e->__toString());
            $_SESSION['admin_flash'] = ['type' => 'danger', 'message' => 'The requested change could not be completed.'];
        }

        $this->redirect('index.php?route=' . $route . '&view=' . rawurlencode($view));
    }

    private function userInput(?string $password, string $role): array
    {
        return [
            'username' => $this->requiredText('username'),
            'password' => $password,
            'email' => $this->validEmail(),
            'full_name' => $this->requiredText('fullName'),
            'role' => $role,
            'age' => $this->optionalInteger('age'),
            'weight' => $this->optionalNumber('weight'),
            'height' => $this->optionalNumber('height'),
        ];
    }

    private function activityInput(int $userId): array
    {
        return [
            'user_id' => $userId,
            'type' => $this->requiredText('activityType'),
            'duration' => $this->nonNegativeInteger('durationMinutes'),
            'calories' => $this->nonNegativeInteger('caloriesBurned'),
            'date' => $this->validDate('activityDate'),
        ];
    }

    private function nutritionInput(int $userId): array
    {
        return [
            'user_id' => $userId,
            'food' => $this->requiredText('foodItem'),
            'calories' => $this->nonNegativeInteger('caloriesConsumed'),
            'date' => $this->validDate('logDate'),
        ];
    }

    private function requiredText(string $key): string
    {
        $value = $this->input($key, '');
        if ($value === '') {
            throw new InvalidArgumentException("The {$key} field is required.");
        }
        return $value;
    }

    private function validEmail(): string
    {
        $email = $this->requiredText('email');
        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            throw new InvalidArgumentException('Enter a valid email address.');
        }
        return $email;
    }

    private function positiveId(string $key): int
    {
        $value = filter_var($this->input($key), FILTER_VALIDATE_INT);
        if ($value === false || $value < 1) {
            throw new InvalidArgumentException("The {$key} field must be a positive integer.");
        }
        return $value;
    }

    private function positiveNumber(string $key): float
    {
        $value = filter_var($this->input($key), FILTER_VALIDATE_FLOAT);
        if ($value === false || $value <= 0) {
            throw new InvalidArgumentException("The {$key} field must be greater than zero.");
        }
        return (float) $value;
    }

    private function nonNegativeInteger(string $key): int
    {
        $value = filter_var($this->input($key), FILTER_VALIDATE_INT);
        if ($value === false || $value < 0) {
            throw new InvalidArgumentException("The {$key} field must be a non-negative integer.");
        }
        return $value;
    }

    private function optionalInteger(string $key): ?int
    {
        $value = $this->input($key, '');
        if ($value === '') {
            return null;
        }
        $number = filter_var($value, FILTER_VALIDATE_INT);
        if ($number === false || $number < 0) {
            throw new InvalidArgumentException("The {$key} field must be a non-negative integer.");
        }
        return $number;
    }

    private function optionalNumber(string $key): ?float
    {
        $value = $this->input($key, '');
        if ($value === '') {
            return null;
        }
        $number = filter_var($value, FILTER_VALIDATE_FLOAT);
        if ($number === false || $number < 0) {
            throw new InvalidArgumentException("The {$key} field must be a non-negative number.");
        }
        return (float) $number;
    }

    private function validDate(string $key): string
    {
        $date = $this->requiredText($key);
        $parsed = DateTime::createFromFormat('!Y-m-d', $date);
        if (!$parsed || $parsed->format('Y-m-d') !== $date) {
            throw new InvalidArgumentException("The {$key} field must be a valid YYYY-MM-DD date.");
        }
        return $date;
    }

    private function validStatus(): string
    {
        $status = strtoupper($this->input('status', ''));
        if (!in_array($status, ['PENDING', 'IN_PROGRESS', 'COMPLETED', 'OVERDUE'], true)) {
            throw new InvalidArgumentException('Select a valid goal status.');
        }
        return $status;
    }

    private function assertRole(string $role): void
    {
        if (!in_array($role, ['USER', 'MANAGER', 'ADMIN'], true)) {
            throw new InvalidArgumentException('Select a valid user role.');
        }
    }

    private function findById(array $rows, string $key, int $id): ?array
    {
        foreach ($rows as $row) {
            if ((int) $row[$key] === $id) {
                return $row;
            }
        }
        return null;
    }

    private function passwordMatches(array $user, string $password): bool
    {
        $stored = $this->users->findForLogin($user['username']);
        if (!$stored) {
            return false;
        }
        return password_verify($password, (string) $stored['password']);
    }
}
