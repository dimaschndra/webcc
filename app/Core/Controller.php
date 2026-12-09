<?php

namespace App\Core;

abstract class Controller
{
    protected function view(string $viewPath, array $data = [], ?string $layout = 'main'): void
    {
        $viewFile = dirname(__DIR__, 2) . '/views/' . ltrim($viewPath, '/') . '.php';
        if (!file_exists($viewFile)) {
            http_response_code(500);
            echo "View not found: " . e($viewPath);
            exit;
        }

        extract($data, EXTR_SKIP);

        ob_start();
        require $viewFile;
        $content = ob_get_clean();

        if ($layout !== null) {
            $layoutFile = dirname(__DIR__, 2) . '/views/layouts/' . $layout . '.php';
            if (!file_exists($layoutFile)) {
                http_response_code(500);
                echo "Layout not found: " . e($layout);
                exit;
            }
            require $layoutFile;
            return;
        }

        echo $content;
    }

    protected function redirect(string $path): void
    {
        header('Location: ' . url($path));
        exit;
    }

    protected function isAuthenticated(): bool
    {
        return isset($_SESSION['user']);
    }

    protected function currentUser(): ?array
    {
        return $_SESSION['user'] ?? null;
    }

    protected function currentProfile(): array
    {
        return $_SESSION['user']['profile'] ?? [];
    }

    protected function requireRole(string|array $allowedRoles): void
    {
        if (!$this->isAuthenticated()) {
            $this->redirect('/login');
        }

        $role = $_SESSION['user']['role'] ?? '';
        if (!in_array($role, (array) $allowedRoles, true)) {
            $this->redirectToDashboard($role);
        }
    }

    protected function redirectToDashboard(string $role): void
    {
        $target = match ($role) {
            'mahasiswa'    => '/mahasiswa/dashboard',
            'perusahaan'   => '/perusahaan/dashboard',
            'admin_kampus' => '/admin-kampus/dashboard',
            'admin_sistem' => '/sysadmin/dashboard',
            default        => '/login',
        };

        $this->redirect($target);
    }
}
