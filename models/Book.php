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

        $query = $this->pdo->prepare(
            "SELECT b.id, b.title, b.author, b.edition, b.book_condition, b.cover, b.description, b.image_files,
                    s.book_id IS NOT NULL AS saved, l.book_id IS NOT NULL AS liked
             FROM bookverse_books b
             LEFT JOIN bookverse_marks s ON s.book_id = b.id AND s.user_id = ? AND s.kind = 'saved'
             LEFT JOIN bookverse_marks l ON l.book_id = b.id AND l.user_id = ? AND l.kind = 'liked'
             WHERE b.owner_id <> ? $filter
             ORDER BY b.created_at DESC, b.id DESC"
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

        // Do not overwrite images replaced by another request.
        $query = $this->pdo->prepare(
            'UPDATE bookverse_books SET title = ?, author = ?, edition = ?, book_condition = ?,
             cover = ?, description = ?, image_files = ? WHERE id = ? AND owner_id = ? AND image_files = ?'
        );
        $query->execute([...$values, $book['id'], $userId, $book['image_files']]);
        if (!$query->rowCount() && ($this->owned($userId, $book['id'])['image_files'] ?? null) !== $book['image_files']) {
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
                 SELECT ?, id, ? FROM bookverse_books WHERE id = ? AND owner_id <> ?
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
