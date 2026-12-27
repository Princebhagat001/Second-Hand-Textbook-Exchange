<?php

require __DIR__ . '/auth_check.php';

// Only trust the current role read from MySQL by auth_check.php.
if ($account['role'] !== 'admin') {
    http_response_code(403);
    exit('Administrator access required.');
}
