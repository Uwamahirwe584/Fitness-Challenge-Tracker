<?php

class Controller
{
    protected function view(string $view, array $data = []): void
    {
        $viewFile = dirname(__DIR__) . DIRECTORY_SEPARATOR . 'Views' . DIRECTORY_SEPARATOR
            . str_replace('/', DIRECTORY_SEPARATOR, $view) . '.php';
        if (!is_file($viewFile)) {
            http_response_code(500);
            echo 'View not found.';
            return;
        }
        extract($data);
        require $viewFile;
    }

    protected function redirect(string $location): never
    {
        header('Location: ' . $location);
        exit;
    }

    protected function currentUser(): ?array
    {
        return $_SESSION['user'] ?? null;
    }

    protected function requireLogin(): array
    {
        $user = $this->currentUser();
        if (!$user) {
            $this->redirect('index.php?route=login');
        }
        return $user;
    }

    protected function requireRole(array $roles): array
    {
        $user = $this->requireLogin();
        if (!in_array(strtoupper($user['role']), $roles, true)) {
            $this->redirect('index.php?route=dashboard');
        }
        return $user;
    }

    protected function input(string $key, $default = null)
    {
        return isset($_POST[$key]) ? trim((string) $_POST[$key]) : $default;
    }
}
