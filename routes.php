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

        if (!in_array($page, ['login', 'register', 'home', 'add', 'edit', 'delete', 'saved', 'liked', 'settings'], true)) {
            http_response_code(405);
            exit;
        }
    } elseif (!in_array($method, ['GET', 'HEAD'], true)) {
        http_response_code(405);
        exit;
    }

    switch ($page) {
        case 'landing':
            if (isset($_SESSION['user_id'])) {
                redirectTo('home');
            }
            return ['landing', ['title' => 'Second Hand Textbook Exchange']];

        case 'home':
        case 'add':
        case 'activity':
        case 'edit':
        case 'delete':
        case 'saved':
        case 'liked':
            require __DIR__ . '/auth_check.php';
            require_once __DIR__ . '/models/Book.php';
            require_once __DIR__ . '/models/BookImages.php';
            require_once __DIR__ . '/controllers/BookController.php';

            $controller = new BookController(new Book(database()));
            [$view, $data] = $controller->show($page, $method, (int) $account['id']);
            return [$view, $data + ['account' => $account]];

        case 'login':
        case 'register':
            return ['auth.' . $page, (new AuthController())->form($page, $method)];

        case 'account':
            require __DIR__ . '/auth_check.php';
            return ['account', ['title' => 'My account', 'account' => $account]];

        case 'settings':
            require __DIR__ . '/auth_check.php';
            require_once __DIR__ . '/controllers/SettingsController.php';
            $controller = new SettingsController(new User(database()));
            return ['settings', $controller->show($account, $method)];

        case 'admin':
            require __DIR__ . '/admin_check.php';
            return ['admin.index', ['title' => 'Admin access', 'account' => $account]];

        default:
            http_response_code(404);
            exit('Page not found.');
    }
}
