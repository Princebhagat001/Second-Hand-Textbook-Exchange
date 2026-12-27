<?php

if (PHP_SAPI !== 'cli') {
    http_response_code(404);
    exit;
}

require __DIR__ . '/../connect.php';
require __DIR__ . '/../models/User.php';

/* CREATING TABLE */
$pdo = database();
$create_table = "CREATE TABLE IF NOT EXISTS bookverse_users (
    id INT UNSIGNED PRIMARY KEY AUTO_INCREMENT,
    email VARCHAR(254) NOT NULL UNIQUE,
    password_hash VARCHAR(255) NOT NULL,
    role ENUM('user', 'admin') NOT NULL DEFAULT 'user',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4";
$pdo->exec($create_table);
echo "BookVerse table ready.\n";

if ($argc === 1) {
    exit;
}

$email = trim($argv[1]);
$role = $argv[2] ?? 'user';

if (!in_array($role, ['user', 'admin'], true)) {
    fwrite(STDERR, "Usage: php database/setup.php email role (user or admin)\n");
    exit(1);
}

echo "Password (12+ characters, max 72 bytes, visible if typed in terminal): ";
$password = rtrim(fgets(STDIN), "\r\n");

$error = User::registrationError($email, $password);
if ($error !== null) {
    fwrite(STDERR, $error . PHP_EOL);
    exit(1);
}

(new User($pdo))->create($email, $password, $role);
echo "Account created.\n";
