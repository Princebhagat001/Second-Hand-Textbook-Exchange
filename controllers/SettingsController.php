<?php

class SettingsController
{
    public function __construct(private User $users)
    {
    }

    public function show(array $account, string $method): array
    {
        $title = 'Settings';
        $nickname = $account['nickname'];
        $email = $account['email'];
        $notice = takeNotice('settings_notice');
        $error = null;
        $action = '';

        if ($method === 'POST') {
            $id = (int) $account['id'];
            $action = $_POST['action'] ?? '';

            try {
                if ($action === 'profile') {
                    $nickname = inputText($_POST, 'nickname');
                    $email = inputText($_POST, 'email');
                    $error = User::profileError($email, $nickname);
                    if ($error === null) {
                        $this->users->updateProfile($id, $nickname, $email);
                        $_SESSION['settings_notice'] = 'Profile saved.';
                        redirectTo('settings');
                    }
                } elseif ($action === 'password') {
                    $error = $this->changePassword($id);
                } else {
                    http_response_code(400);
                    exit('Invalid settings action.');
                }
            } catch (PDOException $exception) {
                if (($exception->errorInfo[1] ?? null) === 1062) {
                    $error = 'That email address is already registered.';
                } else {
                    error_log('BookVerse settings error ' . $exception->getCode());
                    http_response_code(503);
                    $error = 'Could not save changes. Please try again later.';
                }
            }
        }

        return compact('title', 'account', 'nickname', 'email', 'notice', 'action', 'error');
    }

    private function changePassword(int $id): string
    {
        $current = $_POST['current_password'] ?? '';
        $new = $_POST['new_password'] ?? '';
        if (!is_string($current) || $current === '') {
            return 'Enter your current password.';
        }

        $error = User::passwordError(is_string($new) ? $new : '');
        if ($error !== null) {
            return $error;
        }

        if (!$this->users->changePassword($id, $current, $new)) {
            return 'Your current password is incorrect.';
        }

        session_regenerate_id(true);
        $_SESSION['token'] = bin2hex(random_bytes(32));
        $_SESSION['settings_notice'] = 'Password updated.';
        redirectTo('settings');
    }
}
