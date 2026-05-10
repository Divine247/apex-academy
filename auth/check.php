<?php
// Session and access helper functions
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

require_once __DIR__ . '/../config/db.php';
require_once __DIR__ . '/../models/User.php';

// Compute application base (useful for redirects when app is in a subfolder)
$base = rtrim(dirname($_SERVER['SCRIPT_NAME']), '/\\');

if (!function_exists('app_url')) {
    function app_url(string $path): string
    {
        global $base;
        $p = ltrim($path, '/');
        if ($base === '' || $base === '.' || $base === '/') return $p;
        return $base . '/' . $p;
    }
}

if (!function_exists('is_logged_in')) {
    function is_logged_in()
    {
        return !empty($_SESSION['user_id']);
    }
}

if (!function_exists('auth_get_current_user')) {
    function auth_get_current_user(PDO $db = null)
    {
        if ($db === null) {
            global $pdo;
            $db = $pdo;
        }
        if (!is_logged_in()) return null;
        return User::findById($db, (int)$_SESSION['user_id']);
    }
}

if (!function_exists('require_login')) {
    function require_login()
    {
        if (!is_logged_in()) {
            header('Location: ' . app_url('login.php?error=login_required'));
            exit;
        }
    }
}
if (!function_exists('require_role_name')) {
    function require_role_name(string $roleName)
    {
        global $pdo;
        require_login();
        $user = auth_get_current_user();
        if (!$user) {
            header('Location: ' . app_url('login.php?error=login_required'));
            exit;
        }
        $name = User::roleName($pdo, (int)$user['role_id']);
        if ($name !== $roleName) {
            header('Location: ' . app_url('portal.php'));
            exit;
        }
    }
}

if (!function_exists('require_any_role')) {
    function require_any_role(array $roleNames)
    {
        global $pdo;
        require_login();
        $user = auth_get_current_user();
        if (!$user) {
            header('Location: ' . app_url('login.php?error=login_required'));
            exit;
        }
        $name = User::roleName($pdo, (int)$user['role_id']);
        if (!in_array($name, $roleNames, true)) {
            header('Location: ' . app_url('portal.php'));
            exit;
        }
    }
}
