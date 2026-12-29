<?php

require_once __DIR__ . '/session_config.php';

if (!is_int($_SESSION['user_id'] ?? null)) {
    redirectTo('login');
}

require_once __DIR__ . '/models/User.php';
require_once __DIR__ . '/connect.php';

try {
    $account = (new User(database()))->findById($_SESSION['user_id']);
} catch (PDOException $exception) {
    error_log('BookVerse account lookup failed: ' . $exception->getCode());
    http_response_code(503);
    exit('Account verification is temporarily unavailable.');
}

if (!$account || $account['blocked']) {
    session_unset();
    session_destroy();
    redirectTo('login');
}
