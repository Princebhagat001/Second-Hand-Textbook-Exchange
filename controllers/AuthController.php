<?php

class AuthController
{
    public function form(string $page, string $method): array
    {
        if (isset($_SESSION['user_id'])) {
            redirectTo('home');
        }

        $registering = $page === 'register';
        $title = $registering ? 'Register' : 'Log in';
        $notice = takeNotice('notice');
        $email = '';
        $nickname = '';
        $error = '';

        if ($method === 'POST') {
            $nickname = inputText($_POST, 'nickname');
            $email = inputText($_POST, 'email');
            $password = is_string($_POST['password'] ?? null) ? $_POST['password'] : '';

            try {
                $error = $registering
                    ? $this->register($email, $password, $nickname)
                    : $this->login($email, $password);
            } catch (PDOException $exception) {
                if ($registering && ($exception->errorInfo[1] ?? null) === 1062) {
                    $error = 'That email address is already registered.';
                } else {
                    error_log('BookVerse authentication error ' . $exception->getCode());
                    http_response_code(503);
                    $error = 'Service temporarily unavailable. Please try again later.';
                }
            }
        }

        return compact('title', 'email', 'nickname', 'error', 'notice', 'registering');
    }

    private function register(string $email, string $password, string $nickname): string
    {
        $error = User::registrationError($email, $password, $nickname);
        if ($error !== null) {
            return $error;
        }

        (new User(database()))->create($email, $password, $nickname);
        $_SESSION['notice'] = 'Account created. Log in to continue.';
        redirectTo('login');
    }

    private function login(string $email, string $password): string
    {
        $error = 'Incorrect email or password.';
        if (
            strlen($email) > 254 || !filter_var($email, FILTER_VALIDATE_EMAIL)
            || $password === '' || strlen($password) > 72 || str_contains($password, "\0")
        ) {
            return $error;
        }

        $users = new User(database());
        $id = $users->authenticate($email, $password);
        $account = $id ? $users->findById($id) : null;
        if ($account && $account['blocked']) {
            return 'Account restricted. Access returns 24 hours after the restriction began.';
        }
        if (!$account || !session_regenerate_id(true)) {
            return $error;
        }

        $_SESSION = ['user_id' => $id, 'last_activity' => time()];
        redirectTo($account['role'] === 'admin' ? 'admin' : 'home');
    }

    public function logout(): never
    {
        session_unset();

        if (ini_get('session.use_cookies')) {
            $params = session_get_cookie_params();
            unset($params['lifetime']);
            $params['expires'] = time() - 3600;
            setcookie(session_name(), '', $params);
        }

        session_destroy();
        redirectTo('login');
    }
}
