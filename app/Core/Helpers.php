<?php

if (!function_exists('e')) {
    function e($string): string
    {
        return htmlspecialchars((string) $string, ENT_QUOTES, 'UTF-8');
    }
}

if (!function_exists('base_url')) {
    function base_url(): string
    {
        $scriptName = $_SERVER['SCRIPT_NAME'] ?? '/index.php';
        $dir = str_replace('\\', '/', dirname($scriptName));
        return $dir === '/' ? '' : rtrim($dir, '/');
    }
}

if (!function_exists('url')) {
    function url(string $path = ''): string
    {
        $cleanPath = '/' . ltrim($path, '/');
        if ($cleanPath === '/') {
            return base_url() . '/';
        }
        return base_url() . $cleanPath;
    }
}

if (!function_exists('asset')) {
    function asset(string $path): string
    {
        return base_url() . '/assets/' . ltrim($path, '/');
    }
}

if (!function_exists('current_path')) {
    function current_path(): string
    {
        $uri = parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH) ?: '/';
        $base = base_url();
        if ($base !== '' && str_starts_with($uri, $base)) {
            $uri = substr($uri, strlen($base));
        }
        return '/' . trim($uri, '/');
    }
}

if (!function_exists('is_active_route')) {
    function is_active_route(string $path): string
    {
        $current = current_path();
        $target = '/' . trim($path, '/');
        return $current === $target ? 'active' : '';
    }
}

if (!function_exists('set_flash')) {
    function set_flash(string $type, string $message): void
    {
        $_SESSION['_flash'][$type] = $message;
    }
}

if (!function_exists('get_flash')) {
    function get_flash(string $type): ?string
    {
        if (!isset($_SESSION['_flash'][$type])) {
            return null;
        }
        $msg = $_SESSION['_flash'][$type];
        unset($_SESSION['_flash'][$type]);
        return $msg;
    }
}

if (!function_exists('status_badge_class')) {
    function status_badge_class(string $status): string
    {
        return match ($status) {
            'active', 'accepted', 'issued', 'verified', 'completed', 'university_approved' => 'badge-green',
            'pending', 'university_review', 'company_review', 'ongoing', 'draft' => 'badge-blue',
            'rejected', 'closed', 'revoked', 'terminated', 'inactive' => 'badge-red',
            default => 'badge-blue',
        };
    }
}
