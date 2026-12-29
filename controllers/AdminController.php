<?php

class AdminController
{
    public function __construct(private Moderation $moderation, private Book $books)
    {
    }

    public function show(string $page, string $method, array $account): array
    {
        $admin = (int) $account['id'];
        if ($method === 'POST') {
            $action = inputText($_POST, 'action');
            $id = positiveId($_POST['id'] ?? null);
            $reason = $action === 'review' ? inputText($_POST, 'reason') : '';
            $revision = inputText($_POST, 'revision');
            $memberAction = in_array($action, ['block', 'delete'], true);
            if (!$id || !isset(Moderation::ACTIONS[$action]) || $page !== ($memberAction ? 'users' : 'admin')
                || (!$memberAction && !ctype_digit($revision))
                || ($action === 'delete' && inputText($_POST, 'confirm') !== 'delete')
                || ($action === 'review' && ($reason === '' || !mb_check_encoding($reason, 'UTF-8') || mb_strlen($reason) > 500))) {
                http_response_code(400);
                exit('Invalid moderation request. Check your selection and review note.');
            }
            try {
                $this->moderation->act($admin, $action, $id, $revision, $reason);
                $_SESSION['admin_notice'] = Moderation::ACTIONS[$action] . '.';
            } catch (DomainException $e) {
                $_SESSION['admin_notice'] = $e->getMessage();
            }
            redirectTo($page);
        }

        $data = match ($page) {
            'users' => ['title' => 'Users', 'users' => $this->moderation->users()],
            'activity' => ['title' => 'Your activity', 'events' => $this->moderation->history($admin)],
            'admin' => ['title' => 'Admin dashboard', 'books' => $this->books->listings($admin, 'admin')],
        };
        $notice = takeNotice('admin_notice');
        return ['admin.index', $data + compact('account', 'page', 'notice')];
    }
}
