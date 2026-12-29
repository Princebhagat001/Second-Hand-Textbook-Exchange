<?php

class BookController
{
    public function __construct(private Book $books)
    {
    }

    public function show(string $page, string $method, int $userId): array
    {
        $title = match ($page) {
            'add' => 'Add a textbook',
            'edit' => 'Update textbook',
            'activity' => 'Your activity',
            default => ucfirst($page),
        };
        $data = compact('page', 'title');

        try {
            if ($page === 'delete') {
                $this->delete($userId, $method);
            }

            if ($page === 'add' || $page === 'edit') {
                return ['home', $data + $this->form($userId, $method, $page === 'edit')];
            }

            if ($method === 'POST') {
                $this->mark($userId);
                redirectTo($page);
            }

            $data['books'] = $page === 'activity'
                ? $this->books->activity($userId)
                : $this->books->listings($userId, $page);
            $data['notice'] = takeNotice('book_notice');
            return ['home', $data];
        } catch (PDOException $exception) {
            error_log('BookVerse listings error ' . $exception->getCode());
            http_response_code(503);
            exit('Book listings are temporarily unavailable. Please try again later.');
        }
    }

    private function ownedBook(int $userId): array
    {
        $id = positiveId($_GET['id'] ?? null);
        $book = $id ? $this->books->owned($userId, $id) : null;
        if (!$book) {
            http_response_code(404);
            exit('Listing not found.');
        }
        return $book;
    }

    private function form(int $userId, string $method, bool $editing): array
    {
        $book = $editing ? $this->ownedBook($userId) : [
            'title' => '', 'author' => '', 'edition' => '', 'book_condition' => 'Good',
            'cover' => '', 'description' => '', 'image_files' => '[]',
        ];
        if ($editing && in_array($book['status'], ['restricted', 'pending'], true)) {
            redirectTo('activity');
        }
        $images = json_decode($book['image_files'], true);
        $conditions = Book::CONDITIONS;
        $covers = Book::COVERS;
        $error = '';

        if ($method === 'POST') {
            if ($editing && inputText($_POST, 'revision') !== (string) $book['revision']) {
                $_SESSION['book_notice'] = 'Listing changed. Please reopen it.';
                redirectTo('activity');
            }
            foreach (['title', 'author', 'edition', 'cover', 'description', 'condition'] as $key) {
                $field = $key === 'condition' ? 'book_condition' : $key;
                $book[$field] = inputText($_POST, $key);
            }

            if ($book['title'] === '' || !$this->validLine($book['title'], 180)
                || $book['author'] === '' || !$this->validLine($book['author'], 120)) {
                $error = 'Enter a title up to 180 characters and an author up to 120 characters.';
            } elseif (!$this->validLine($book['edition'], 60) || !in_array($book['book_condition'], $conditions, true)) {
                $error = 'Check the edition and select a book condition.';
            } elseif (!in_array($book['cover'], $covers, true)) {
                $error = 'Select a cover type.';
            } elseif (!mb_check_encoding($book['description'], 'UTF-8') || mb_strlen($book['description'], 'UTF-8') > 2000) {
                $error = 'Keep the description within 2,000 characters.';
            } else {
                $error = $this->save($userId, $book, $images);
            }
        }

        return compact('book', 'images', 'error', 'conditions', 'covers', 'editing');
    }

    private function validLine(string $text, int $limit): bool
    {
        return mb_check_encoding($text, 'UTF-8')
            && !str_contains($text, "\n")
            && !str_contains($text, "\r")
            && mb_strlen($text, 'UTF-8') <= $limit;
    }

    private function save(int $userId, array $book, array $images): string
    {
        $removed = [];
        foreach ($images as $name) {
            if (isset($_POST['remove'][$name])) {
                $removed[] = $name;
            }
        }
        $kept = array_values(array_diff($images, $removed));
        $added = [];
        try {
            $added = BookImages::upload($_FILES['images'] ?? [], count($kept));
            $this->books->save($userId, $book, [...$kept, ...$added]);
        } catch (PDOException $exception) {
            BookImages::remove($added);
            throw $exception;
        } catch (RuntimeException $exception) {
            BookImages::remove($added);
            return $exception->getMessage();
        }

        BookImages::remove($removed);
        $_SESSION['book_notice'] = ($book['status'] ?? '') === 'changes'
            ? 'Resubmitted for admin approval.'
            : (isset($book['id']) ? 'Listing updated.' : 'Listing published.');
        redirectTo('activity');
    }

    private function delete(int $userId, string $method): never
    {
        if ($method !== 'POST' || ($_POST['confirm'] ?? '') !== 'delete') {
            http_response_code($method === 'POST' ? 400 : 405);
            exit('Confirm deletion from Your activity.');
        }

        $book = $this->ownedBook($userId);
        if ($this->books->delete($userId, $book)) {
            BookImages::remove(json_decode($book['image_files'], true));
            $_SESSION['book_notice'] = 'Listing deleted.';
        } else {
            $_SESSION['book_notice'] = 'Listing changed. Check it before deleting.';
        }
        redirectTo('activity');
    }

    private function mark(int $userId): void
    {
        $bookId = positiveId($_POST['book_id'] ?? null);
        $kind = $_POST['kind'] ?? '';
        $enabled = $_POST['enabled'] ?? '';

        if ($bookId === null || !in_array($kind, ['saved', 'liked'], true)
            || !in_array($enabled, ['0', '1'], true)) {
            http_response_code(400);
            exit('Invalid book selection.');
        }

        $this->books->setMark($userId, $bookId, $kind, $enabled === '1');
    }
}
