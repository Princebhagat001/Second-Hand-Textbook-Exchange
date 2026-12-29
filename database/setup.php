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
    nickname VARCHAR(40) NOT NULL,
    email VARCHAR(254) NOT NULL UNIQUE,
    password_hash VARCHAR(255) NOT NULL,
    role ENUM('user', 'admin') NOT NULL DEFAULT 'user',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4";
$pdo->exec($create_table);

// Preserve accounts created before nicknames were introduced.
if (!$pdo->query("SHOW COLUMNS FROM bookverse_users LIKE 'nickname'")->fetch()) {
    $pdo->exec("ALTER TABLE bookverse_users ADD nickname VARCHAR(40) NOT NULL DEFAULT 'Member' AFTER id");
}

$create_table = "CREATE TABLE IF NOT EXISTS bookverse_books (
    id INT UNSIGNED PRIMARY KEY AUTO_INCREMENT,
    owner_id INT UNSIGNED NOT NULL,
    title VARCHAR(180) NOT NULL,
    author VARCHAR(120) NOT NULL,
    edition VARCHAR(60) NOT NULL DEFAULT '',
    book_condition ENUM('Like new', 'Good', 'Fair') NOT NULL,
    cover VARCHAR(16) DEFAULT NULL,
    description TEXT,
    image_files VARCHAR(160) NOT NULL DEFAULT '[]',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (owner_id) REFERENCES bookverse_users(id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4";
$pdo->exec($create_table);

if (!$pdo->query("SHOW COLUMNS FROM bookverse_users LIKE 'restricted_until'")->fetch()) {
    $pdo->exec("ALTER TABLE bookverse_users ADD restricted_until DATETIME NULL");
}

$pdo->exec("CREATE TABLE IF NOT EXISTS bookverse_actions (
    id INT UNSIGNED PRIMARY KEY AUTO_INCREMENT,
    admin_id INT UNSIGNED NOT NULL,
    target VARCHAR(255) NOT NULL,
    action_name VARCHAR(32) NOT NULL,
    reason VARCHAR(500) NOT NULL,
    acted_at DATETIME NOT NULL,
    FOREIGN KEY (admin_id) REFERENCES bookverse_users(id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4");

// Upgrade existing listings without assigning an unknown cover type.
$columns = $pdo->query('SHOW COLUMNS FROM bookverse_books')->fetchAll(PDO::FETCH_COLUMN);
foreach ([
    'status' => "ENUM('published','restricted','changes','pending') NOT NULL DEFAULT 'published'",
    'review_note' => "VARCHAR(500) NOT NULL DEFAULT ''",
    'revision' => 'INT UNSIGNED NOT NULL DEFAULT 0',
    'cover' => 'VARCHAR(16) DEFAULT NULL',
    'description' => 'TEXT',
    'image_files' => "VARCHAR(160) NOT NULL DEFAULT '[]'",
] as $column => $definition) {
    if (!in_array($column, $columns, true)) {
        $pdo->exec("ALTER TABLE bookverse_books ADD $column $definition");
    }
}

$create_table = "CREATE TABLE IF NOT EXISTS bookverse_marks (
    user_id INT UNSIGNED NOT NULL,
    book_id INT UNSIGNED NOT NULL,
    kind ENUM('saved', 'liked') NOT NULL,
    PRIMARY KEY (user_id, book_id, kind),
    FOREIGN KEY (user_id) REFERENCES bookverse_users(id) ON DELETE CASCADE,
    FOREIGN KEY (book_id) REFERENCES bookverse_books(id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4";
$pdo->exec($create_table);
echo "BookVerse tables ready.\n";

if ($argc === 1) {
    exit;
}

$email = trim($argv[1]);
$role = $argv[2] ?? 'user';

if (!in_array($role, ['user', 'admin'], true)) {
    fwrite(STDERR, "Usage: php database/setup.php email role (user or admin)\n");
    exit(1);
}

echo "Nickname: ";
$nickname = trim(fgets(STDIN));
echo "Password (12+ characters, max 72 bytes, visible if typed in terminal): ";
$password = rtrim(fgets(STDIN), "\r\n");

$error = User::registrationError($email, $password, $nickname);
if ($error !== null) {
    fwrite(STDERR, $error . PHP_EOL);
    exit(1);
}

(new User($pdo))->create($email, $password, $nickname, $role);
echo "Account created.\n";
