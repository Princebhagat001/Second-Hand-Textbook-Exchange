<?php

class Book
{
    public const CONDITIONS = ['Like new', 'Good', 'Fair'];
    public const COVERS = ['Hard cover', 'Soft paper'];

    public function __construct(private PDO $pdo)
    {
    }

    public function listings(int $userId, string $page): array
    {
        $filter = match ($page) {
            'saved' => 'AND s.book_id IS NOT NULL',
            'liked' => 'AND l.book_id IS NOT NULL',
            default => '',
        };

        $order = $page === 'admin' ? "FIELD(b.status,'pending','changes','restricted','published')," : '';
        $visibility = $page === 'admin' ? '' : "AND b.status = 'published'";
        $query = $this->pdo->prepare(
            "SELECT b.*, u.nickname,
                    s.book_id IS NOT NULL AS saved, l.book_id IS NOT NULL AS liked
             FROM bookverse_books b
             JOIN bookverse_users u ON u.id = b.owner_id
             LEFT JOIN bookverse_marks s ON s.book_id = b.id AND s.user_id = ? AND s.kind = 'saved'
             LEFT JOIN bookverse_marks l ON l.book_id = b.id AND l.user_id = ? AND l.kind = 'liked'
             WHERE b.owner_id <> ? $visibility $filter
             ORDER BY $order b.created_at DESC, b.id DESC"
        );
        $query->execute([$userId, $userId, $userId]);

        return $query->fetchAll();
    }

    public function activity(int $userId): array
    {
        $query = $this->pdo->prepare(
            "SELECT b.*,
                (SELECT COUNT(*) FROM bookverse_marks WHERE book_id = b.id AND kind = 'liked') AS likes,
                (SELECT COUNT(*) FROM bookverse_marks WHERE book_id = b.id AND kind = 'saved') AS saves
             FROM bookverse_books b WHERE b.owner_id = ?
             ORDER BY b.created_at DESC, b.id DESC"
        );
        $query->execute([$userId]);
        return $query->fetchAll();
    }

    public function owned(int $userId, int $id): ?array
    {
        $query = $this->pdo->prepare('SELECT * FROM bookverse_books WHERE id = ? AND owner_id = ?');
        $query->execute([$id, $userId]);
        return $query->fetch() ?: null;
    }

    public function save(int $userId, array $book, array $images): void
    {
        $values = [
            $book['title'], $book['author'], $book['edition'], $book['book_condition'],
            $book['cover'], $book['description'], json_encode($images, JSON_THROW_ON_ERROR),
        ];
        if (!isset($book['id'])) {
            $query = $this->pdo->prepare(
                'INSERT INTO bookverse_books
                 (title, author, edition, book_condition, cover, description, image_files, owner_id)
                 VALUES (?, ?, ?, ?, ?, ?, ?, ?)'
            );
            $query->execute([...$values, $userId]);
            return;
        }

        if (in_array($book['status'], ['restricted', 'pending'], true)) {
            throw new RuntimeException('Listing locked for moderation.');
        }
        if ($book['status'] === 'changes') {
            $old = $this->owned($userId, $book['id']);
            if (!$old || $values === [
                $old['title'], $old['author'], $old['edition'], $old['book_condition'],
                $old['cover'], $old['description'] ?? '', $old['image_files'],
            ]) {
                throw new RuntimeException('Make the requested changes before resubmitting.');
            }
        }
        $query = $this->pdo->prepare(
            'UPDATE bookverse_books SET title = ?, author = ?, edition = ?, book_condition = ?,
             cover = ?, description = ?, image_files = ?, status = ?, revision = revision + 1
             WHERE id = ? AND owner_id = ? AND revision = ?'
        );
        $status = $book['status'] === 'changes' ? 'pending' : 'published';
        $query->execute([...$values, $status, $book['id'], $userId, $book['revision']]);
        if (!$query->rowCount()) {
            throw new RuntimeException('This listing changed. Reload it before updating.');
        }
    }

    public function delete(int $userId, array $book): bool
    {
        $query = $this->pdo->prepare(
            'DELETE FROM bookverse_books WHERE id = ? AND owner_id = ? AND image_files = ?'
        );
        $query->execute([$book['id'], $userId, $book['image_files']]);
        return $query->rowCount() === 1;
    }

    public function setMark(int $userId, int $bookId, string $kind, bool $enabled): void
    {
        if ($enabled) {
            $query = $this->pdo->prepare(
                'INSERT INTO bookverse_marks (user_id, book_id, kind)
                 SELECT ?, id, ? FROM bookverse_books WHERE id = ? AND owner_id <> ? AND status = \'published\'
                 ON DUPLICATE KEY UPDATE kind = bookverse_marks.kind'
            );
            $query->execute([$userId, $kind, $bookId, $userId]);
        } else {
            $query = $this->pdo->prepare(
                'DELETE FROM bookverse_marks WHERE user_id = ? AND book_id = ? AND kind = ?'
            );
            $query->execute([$userId, $bookId, $kind]);
        }
    }
}
