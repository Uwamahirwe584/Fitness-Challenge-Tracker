<?php

class AuthController extends Controller
{
    private UserModel $users;

    public function __construct(private PDO $db)
    {
        $this->users = new UserModel($db);
    }

    public function login(): void
    {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $username = $this->input('username', '');
            $password = $this->input('password', '');
            $user = $this->users->findForLogin($username);
            $valid = $user && password_verify($password, (string) $user['password']);
            if ($valid) {
                if (password_needs_rehash((string) $user['password'], PASSWORD_DEFAULT)) {
                    $this->users->updatePassword((int) $user['user_id'], $password);
                }
                session_regenerate_id(true);
                unset($user['password']);
                $_SESSION['user'] = $user;
                $role = strtoupper($user['role']);
                if ($role === 'ADMIN') $this->redirect('index.php?route=admin');
                if ($role === 'MANAGER') $this->redirect('index.php?route=manager');
                $this->redirect('index.php?route=dashboard');
            }
            $this->view('auth/login', ['error' => 'Invalid username or password']);
            return;
        }
        $this->view('auth/login');
    }

    public function register(): void
    {
        $error = null;
        $message = null;
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $password = $this->input('password', '');
            if (strlen($password) < 8) {
                $error = 'Password must contain at least 8 characters.';
            } elseif ($password !== $this->input('confirmPassword', null)) {
                $error = 'Passwords do not match!';
            } else {
                try {
                    $ok = $this->users->register([
                        'full_name' => $this->input('fullName', ''),
                        'email' => $this->input('email', ''),
                        'username' => $this->input('username', ''),
                        'password' => $password,
                        'age' => $this->input('age', ''),
                        'weight' => $this->input('weight', ''),
                        'height' => $this->input('height', ''),
                    ]);
                    $message = $ok ? 'Registration successful! You can now log in.' : 'Registration failed.';
                } catch (PDOException $e) {
                    $error = 'Registration failed. Username or email might already exist.';
                }
            }
        }
        $this->view('auth/register', compact('error', 'message'));
    }

    public function logout(): void
    {
        $_SESSION = [];
        if (ini_get('session.use_cookies')) {
            $params = session_get_cookie_params();
            setcookie(session_name(), '', time() - 42000, $params['path'], $params['domain'], $params['secure'], $params['httponly']);
        }
        session_destroy();
        $this->redirect('index.php');
    }
}
