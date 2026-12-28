<?php

function database(): PDO
{
    static $pdo = null;

    if ($pdo === null) {
        require __DIR__ . '/config.php';

        if (PHP_SAPI === 'cli' && getenv('BOOKVERSE_TUNNEL') === '1') {
            $dsn = "mysql:host=127.0.0.1;port=3307;dbname=$db;charset=$charset";
        }

        $pdo = new PDO($dsn, $user, $pass, [
            PDO::ATTR_EMULATE_PREPARES => false,
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        ]);
    }

    return $pdo;
}
