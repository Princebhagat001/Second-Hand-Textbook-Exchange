<?php

function route(mixed $page, string $method): array
{
    if (!is_string($page)) {
        http_response_code(400);
        exit('Invalid page.');
    }

    if ($method === 'POST') {
        $token = $_POST['token'] ?? null;
        if (!is_string($token) || !hash_equals($_SESSION['token'], $token)) {
            http_response_code(403);
            exit('Please reload the page and try again.');
        }

        if ($page === 'logout') {
            (new AuthController())->logout();
        }

        if (!in_array($page, ['login', 'register'], true)) {
            http_response_code(405);
            exit;
        }
    } elseif (!in_array($method, ['GET', 'HEAD'], true)) {
        http_response_code(405);
        exit;
    }

    switch ($page) {
        case 'home':
            return ['home', ['title' => 'Second Hand Textbook Exchange']];

        case 'login':
        case 'register':
            return ['auth.' . $page, (new AuthController())->form($page, $method)];

        case 'account':
            require __DIR__ . '/auth_check.php';
            return ['account', ['title' => 'My account', 'account' => $account]];

        case 'admin':
            require __DIR__ . '/admin_check.php';
            return ['admin.index', ['title' => 'Admin access', 'account' => $account]];

        default:
            http_response_code(404);
            exit('Page not found.');
    }
}
