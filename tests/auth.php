<?php

if (PHP_SAPI !== 'cli') {
    http_response_code(404);
    exit;
}

require __DIR__ . '/../models/User.php';
require __DIR__ . '/../session_config.php';

function check(bool $condition, string $message): void
{
    if (!$condition) {
        throw new RuntimeException($message);
    }
}

$email = 'reader@example.org';
check(User::registrationError('invalid', str_repeat('a', 12)) !== null, 'Invalid email');
check(User::registrationError($email, str_repeat('é', 6)) !== null, 'Six characters, twelve bytes');
check(User::registrationError($email, str_repeat('é', 12)) === null, 'Twelve characters');
check(User::registrationError($email, str_repeat('a', 72)) === null, 'Maximum length');
check(User::registrationError($email, str_repeat('a', 73)) !== null, 'Too many bytes');
check(User::registrationError($email, str_repeat('a', 12) . "\0") !== null, 'Null byte');

$_SESSION = [];
check(!sessionExpired(1000), 'Guest session');
$_SESSION = ['user_id' => 1];
check(sessionExpired(1000), 'Missing timestamp');
$_SESSION['last_activity'] = 1000;
check(!sessionExpired(2799), 'Active before timeout');
check($_SESSION['last_activity'] === 2799, 'Activity renewed');
check(sessionExpired(4599), 'Expired at thirty minutes');
session_destroy();

echo "Registration and inactivity checks passed.\n";
