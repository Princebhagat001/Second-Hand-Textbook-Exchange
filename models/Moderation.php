<?php

class Moderation
{
    public const ACTIONS = [
        'block' => 'Restricted account for 24 hours', 'delete' => 'Deleted account',
        'restrict' => 'Restricted listing', 'restore' => 'Restored listing',
        'review' => 'Requested changes', 'approve' => 'Approved revision',
    ];

    public function __construct(private PDO $pdo)
    {
    }

    public function users(): array
    {
        return $this->pdo->query("SELECT id, nickname, email,
            IF(restricted_until > UTC_TIMESTAMP(), restricted_until, NULL) AS until_time
            FROM bookverse_users WHERE role = 'user' ORDER BY id DESC")->fetchAll();
    }

    public function history(int $admin): array
    {
        $query = $this->pdo->prepare('SELECT * FROM bookverse_actions WHERE admin_id = ? ORDER BY id DESC');
        $query->execute([$admin]);
        return $query->fetchAll();
    }

    public function act(int $admin, string $action, int $id, string $revision, string $reason): void
    {
        $images = [];
        $this->pdo->beginTransaction();
        try {
            if ($action === 'block' || $action === 'delete') {
                $query = $this->pdo->prepare("SELECT nickname FROM bookverse_users WHERE id = ? AND role = 'user' FOR UPDATE");
                $query->execute([$id]);
                $name = $query->fetchColumn();
                if ($name === false) {
                    throw new DomainException('Member unavailable.');
                }
                $target = "Member #$id";
                if ($action === 'delete') {
                    $query = $this->pdo->prepare('SELECT image_files FROM bookverse_books WHERE owner_id = ? FOR UPDATE');
                    $query->execute([$id]);
                    foreach ($query->fetchAll(PDO::FETCH_COLUMN) as $files) {
                        $images = [...$images, ...json_decode($files, true)];
                    }
                    $query = $this->pdo->prepare('DELETE FROM bookverse_users WHERE id = ?');
                } else {
                    $target .= " · $name";
                    $query = $this->pdo->prepare('UPDATE bookverse_users SET restricted_until = UTC_TIMESTAMP() + INTERVAL 24 HOUR
                        WHERE id = ? AND (restricted_until IS NULL OR restricted_until <= UTC_TIMESTAMP())');
                }
                $query->execute([$id]);
            } else {
                $query = $this->pdo->prepare('SELECT status, title FROM bookverse_books WHERE id = ? AND revision = ? FOR UPDATE');
                $query->execute([$id, $revision]);
                $book = $query->fetch();
                $status = $book['status'] ?? '';
                $next = match (true) {
                    $action === 'review' && in_array($status, ['published','pending','restricted'], true) => 'changes',
                    $action === 'approve' && $status === 'pending' => 'published',
                    $action === 'restrict' && $status === 'published' => 'restricted',
                    $action === 'restore' && $status === 'restricted' => 'published',
                    default => throw new DomainException('Listing changed. Check the latest version.'),
                };
                $target = "Listing #$id · " . $book['title'];
                $query = $this->pdo->prepare('UPDATE bookverse_books SET status = ?, review_note = ?, revision = revision + 1 WHERE id = ?');
                $query->execute([$next, $reason, $id]);
            }
            if (!$query->rowCount()) {
                throw new DomainException('No change. Check the current restriction.');
            }
            $query = $this->pdo->prepare('INSERT INTO bookverse_actions (admin_id,target,action_name,reason,acted_at)
                VALUES (?,?,?,?,UTC_TIMESTAMP())');
            $query->execute([$admin, $target, $action, $reason]);
            $this->pdo->commit();
        } catch (Throwable $e) {
            if ($this->pdo->inTransaction()) {
                $this->pdo->rollBack();
            }
            throw $e;
        }
        BookImages::remove($images);
    }
}
