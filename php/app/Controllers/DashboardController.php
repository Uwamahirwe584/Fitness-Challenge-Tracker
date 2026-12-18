<?php

class DashboardController extends Controller
{
    private GoalModel $goals;
    private ActivityModel $activities;
    private NutritionModel $nutrition;
    private ProgressService $progress;
    private UserModel $users;
    private ProfilePhotoService $profilePhotos;

    public function __construct(private PDO $db)
    {
        $this->goals = new GoalModel($db);
        $this->activities = new ActivityModel($db);
        $this->nutrition = new NutritionModel($db);
        $this->users = new UserModel($db);
        $this->profilePhotos = new ProfilePhotoService();
        $this->progress = new ProgressService($this->goals, $this->activities, $this->nutrition);
    }

    public function home(): void
    {
        $user = $this->requireLogin();
        $role = strtoupper($user['role']);
        if ($role === 'ADMIN') $this->redirect('index.php?route=admin');
        if ($role === 'MANAGER') $this->redirect('index.php?route=manager');
        $this->progress->recalculate((int) $user['user_id']);
        $flash = $_SESSION['dashboard_flash'] ?? null;
        unset($_SESSION['dashboard_flash']);
        $section = (string) ($_GET['section'] ?? '');
        if (!in_array($section, ['goals', 'activities', 'nutrition'], true)) {
            $section = '';
        }
        $this->view('dashboard/index', [
            'user' => $user,
            'goals' => $this->goals->forUser((int) $user['user_id']),
            'activities' => $this->activities->forUser((int) $user['user_id']),
            'nutritionList' => $this->nutrition->forUser((int) $user['user_id']),
            'flash' => $flash,
            'section' => $section,
        ]);
    }

    public function goal(): void
    {
        $user = $this->requireLogin();
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $action = $this->input('action');
            if ($this->isRegularUser($user) && in_array($action, ['updateStatus', 'delete'], true)) {
                $_SESSION['dashboard_flash'] = 'Users cannot edit or delete goals.';
                $this->redirect('index.php?route=dashboard');
                return;
            }
            if ($action === 'add') {
                $this->goals->add([
                    'user_id' => $user['user_id'], 'title' => $this->input('title'),
                    'description' => $this->input('description'), 'target' => (float) $this->input('target', 0),
                    'startdate' => $this->input('startDate'), 'deadline' => $this->input('deadline'),
                ]);
            } elseif ($action === 'updateStatus') {
                $this->goals->setStatus((int) $this->input('goalId'), (int) $user['user_id'], strtoupper($this->input('status', 'PENDING')));
            } elseif ($action === 'delete') {
                $this->goals->delete((int) $this->input('goalId'), (int) $user['user_id']);
            }
            $this->progress->recalculate((int) $user['user_id']);
        }
        $this->redirect('index.php?route=dashboard');
    }

    public function activity(): void
    {
        $user = $this->requireLogin();
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $action = $this->input('action');
            if ($this->isRegularUser($user) && $action === 'delete') {
                $_SESSION['dashboard_flash'] = 'Users cannot delete activities.';
                $this->redirect('index.php?route=dashboard');
                return;
            }
            if ($action === 'add') {
                $this->activities->add([
                    'user_id' => $user['user_id'], 'type' => $this->input('type'),
                    'duration' => (int) $this->input('duration', 0),
                    'calories' => (int) $this->input('calories', 0),
                    'date' => $this->input('date'),
                ]);
            } elseif ($action === 'delete') {
                $this->activities->delete((int) $this->input('activityId'), (int) $user['user_id']);
            }
            $this->progress->recalculate((int) $user['user_id']);
        }
        $this->redirect('index.php?route=dashboard');
    }

    public function nutrition(): void
    {
        $user = $this->requireLogin();
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $action = $this->input('action');
            if ($this->isRegularUser($user) && $action === 'delete') {
                $_SESSION['dashboard_flash'] = 'Users cannot delete nutrition records.';
                $this->redirect('index.php?route=dashboard');
                return;
            }
            if ($action === 'add') {
                $this->nutrition->add([
                    'user_id' => $user['user_id'], 'food' => $this->input('food'),
                    'calories' => (int) $this->input('calories', 0), 'date' => $this->input('date'),
                ]);
            } elseif ($action === 'delete') {
                $this->nutrition->delete((int) $this->input('logId'), (int) $user['user_id']);
            }
            $this->progress->recalculate((int) $user['user_id']);
        }
        $this->redirect('index.php?route=dashboard');
    }

    public function profile(): void
    {
        $user = $this->requireLogin();
        $error = null;
        $message = null;
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            if ($this->input('action', '') === 'uploadPhoto') {
                try {
                    $photo = $this->profilePhotos->store($_FILES['profilePhoto'] ?? []);
                    if (!$this->users->updateProfilePhoto((int) $user['user_id'], $photo)) {
                        $this->profilePhotos->delete($photo);
                        throw new RuntimeException('Profile photo could not be saved.');
                    }
                    $this->profilePhotos->delete($user['profile_photo'] ?? null);
                    $updated = $this->users->findById((int) $user['user_id']);
                    if (!$updated) {
                        throw new RuntimeException('Updated profile was not found.');
                    }
                    unset($updated['password']);
                    $_SESSION['user'] = $updated;
                    $user = $updated;
                    $message = 'Profile photo updated successfully!';
                } catch (InvalidArgumentException $e) {
                    $error = $e->getMessage();
                } catch (PDOException $e) {
                    error_log($e->__toString());
                    $error = 'Profile photo could not be saved.';
                } catch (RuntimeException $e) {
                    error_log($e->__toString());
                    $error = 'Profile photo could not be uploaded.';
                }
            } elseif ($this->isRegularUser($user)) {
                $error = 'Users cannot edit their profile.';
            } else {
                $updated = array_merge($user, [
                    'full_name' => $this->input('fullName'),
                    'email' => $this->input('email'),
                    'age' => (int) $this->input('age', 0),
                    'weight_kg' => (float) $this->input('weight', 0),
                    'height_cm' => (float) $this->input('height', 0),
                ]);
                if ($this->users->updateProfile($updated)) {
                    $_SESSION['user'] = $updated;
                    $user = $updated;
                    $message = 'Profile updated successfully!';
                } else {
                    $error = 'Failed to update profile.';
                }
            }
        }
        $this->view('dashboard/profile', compact('user', 'message', 'error'));
    }

    public function settings(): void
    {
        $user = $this->requireLogin();
        $error = null;
        $message = null;

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $action = $this->input('action', '');
            try {
                if ($action === 'changeUsername') {
                    $username = $this->input('username', '');
                    if ($username === '') {
                        throw new InvalidArgumentException('Username is required.');
                    }
                    if (!$this->users->updateUsername((int) $user['user_id'], $username)) {
                        throw new RuntimeException('Username could not be changed.');
                    }
                    $updated = $this->users->findById((int) $user['user_id']);
                    if (!$updated) {
                        throw new RuntimeException('Updated user record was not found.');
                    }
                    unset($updated['password']);
                    $_SESSION['user'] = $updated;
                    $user = $updated;
                    $message = 'Username changed successfully!';
                } elseif ($action === 'changePassword') {
                    $currentPassword = $this->input('currentPassword', '');
                    $newPassword = $this->input('newPassword', '');
                    $confirmPassword = $this->input('confirmPassword', '');
                    $stored = $this->users->findById((int) $user['user_id']);
                    if (!$stored || (
                        !password_verify($currentPassword, (string) $stored['password'])
                    )) {
                        throw new InvalidArgumentException('Current password is incorrect.');
                    }
                    if (strlen($newPassword) < 8 || $newPassword !== $confirmPassword) {
                        throw new InvalidArgumentException('New passwords must match and contain at least 8 characters.');
                    }
                    if (!$this->users->updatePassword((int) $user['user_id'], $newPassword)) {
                        throw new RuntimeException('Password could not be changed.');
                    }
                    $message = 'Password changed successfully!';
                } else {
                    throw new InvalidArgumentException('Unknown settings action.');
                }
            } catch (InvalidArgumentException $e) {
                $error = $e->getMessage();
            } catch (PDOException $e) {
                error_log($e->__toString());
                $error = $action === 'changeUsername'
                    ? 'That username is already in use.'
                    : 'Password could not be changed.';
            } catch (RuntimeException $e) {
                error_log($e->__toString());
                $error = 'The requested setting could not be changed.';
            }
        }

        $this->view('dashboard/settings', compact('user', 'message', 'error'));
    }

    public function reports(): void
    {
        $user = $this->requireLogin();
        $this->progress->recalculate((int) $user['user_id']);
        $this->view('dashboard/reports', [
            'user' => $this->users->findById((int) $user['user_id']) ?? $user,
            'goals' => $this->goals->forUser((int) $user['user_id']),
            'activities' => $this->activities->forUser((int) $user['user_id']),
            'nutritionList' => $this->nutrition->forUser((int) $user['user_id']),
        ]);
    }

    private function isRegularUser(array $user): bool
    {
        return strtoupper((string) ($user['role'] ?? '')) === 'USER';
    }
}
