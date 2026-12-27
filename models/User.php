<?php

class User
{
    public function __construct(private PDO $pdo)
    {
    }

    public static function registrationError(string $email, string $password): ?string
    {
        if (strlen($email) > 254 || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
            return 'Enter a valid email address.';
        }

        if (strlen($password) > 72 || str_contains($password, "\0") || !preg_match('/^.{12,}$/us', $password)) {
            return 'Use at least 12 characters and no more than 72 bytes.';
        }

        return null;
    }

    public function authenticate(string $email, string $password): ?int
    {
        $query = $this->pdo->prepare(
            'SELECT id, password_hash FROM bookverse_users WHERE email = ?'
        );
        $query->execute([$email]);
        $user = $query->fetch(PDO::FETCH_ASSOC);

        if (!$user || !password_verify($password, $user['password_hash'])) {
            return null;
        }

        return (int) $user['id'];
    }

    public function findById(int $id): ?array
    {
        $query = $this->pdo->prepare(
            'SELECT id, email, role FROM bookverse_users WHERE id = ?'
        );
        $query->execute([$id]);

        return $query->fetch(PDO::FETCH_ASSOC) ?: null;
    }

    public function create(string $email, string $password, string $role = 'user'): void
    {
        // Only the command-line setup script can provision administrators.
        if ($role !== 'user' && !(PHP_SAPI === 'cli' && $role === 'admin')) {
            throw new InvalidArgumentException('Invalid account role.');
        }

        $query = $this->pdo->prepare(
            'INSERT INTO bookverse_users (email, password_hash, role) VALUES (?, ?, ?)'
        );
        $query->execute([
            $email,
            password_hash($password, PASSWORD_DEFAULT),
            $role,
        ]);
    }
}
