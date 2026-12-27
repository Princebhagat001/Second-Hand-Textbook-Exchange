<?php

const IDLE_TIMEOUT = 30 * 60;

function redirectTo(string $page): never
{
    header('Location: index.php?page=' . $page, true, 303);
    exit;
}

function sessionExpired(int $now): bool
{
    if (!isset($_SESSION['user_id'])) {
        return false;
    }

    $lastActivity = $_SESSION['last_activity'] ?? null;
    if (!is_int($lastActivity) || $now - $lastActivity >= IDLE_TIMEOUT) {
        return true;
    }

    $_SESSION['last_activity'] = $now;
    return false;
}

session_name('BOOKVERSE');
session_set_cookie_params([
    'lifetime' => 0,
    'path' => '/',
    'secure' => !empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off',
    'httponly' => true,
    'samesite' => 'Lax',
]);

session_start([
    'gc_maxlifetime' => max(IDLE_TIMEOUT, (int) ini_get('session.gc_maxlifetime')),
    'use_strict_mode' => true,
    'use_only_cookies' => true,
]);

if (sessionExpired(time())) {
    session_unset();
    session_regenerate_id(true);
    $_SESSION['notice'] = 'Your session expired after inactivity. Please log in again.';
    redirectTo('login');
}

$_SESSION['token'] ??= bin2hex(random_bytes(32));
