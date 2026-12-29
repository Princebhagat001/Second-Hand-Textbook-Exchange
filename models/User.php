<?php

class User
{
    public function __construct(private PDO $pdo)
    {
    }

    public static function registrationError(string $email, string $password, string $nickname): ?string
    {
        return self::profileError($email, $nickname) ?? self::passwordError($password);
    }

    public static function profileError(string $email, string $nickname): ?string
    {
        if (!preg_match('/^[^\p{Cc}]{1,40}$/uD', $nickname) || !preg_match('/\S/u', $nickname)) {
            return 'Enter a nickname of 1 to 40 characters.';
        }

        if (strlen($email) > 254 || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
            return 'Enter a valid email address.';
        }

        return null;
    }

    public static function passwordError(string $password): ?string
    {
        if (strlen($password) > 72 || str_contains($password, "\0")
            || !mb_check_encoding($password, 'UTF-8') || mb_strlen($password, 'UTF-8') < 12) {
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
        $user = $query->fetch();

        if (!$user || !password_verify($password, $user['password_hash'])) {
            return null;
        }

        return (int) $user['id'];
    }

    public function findById(int $id): ?array
    {
        $query = $this->pdo->prepare(
            'SELECT id, nickname, email, role, restricted_until > UTC_TIMESTAMP() AS blocked FROM bookverse_users WHERE id = ?'
        );
        $query->execute([$id]);

        return $query->fetch() ?: null;
    }

    public function updateProfile(int $id, string $nickname, string $email): void
    {
        $query = $this->pdo->prepare('UPDATE bookverse_users SET nickname = ?, email = ? WHERE id = ?');
        $query->execute([$nickname, $email, $id]);
    }

    public function changePassword(int $id, string $current, string $new): bool
    {
        $query = $this->pdo->prepare('SELECT password_hash FROM bookverse_users WHERE id = ?');
        $query->execute([$id]);
        $hash = $query->fetchColumn();

        if (!$hash || strlen($current) > 72 || str_contains($current, "\0") || !password_verify($current, $hash)) {
            return false;
        }

        // Do not overwrite a password changed by another request since verification.
        $query = $this->pdo->prepare(
            'UPDATE bookverse_users SET password_hash = ? WHERE id = ? AND password_hash = ?'
        );
        $query->execute([password_hash($new, PASSWORD_DEFAULT), $id, $hash]);
        return $query->rowCount() === 1;
    }

    public function create(string $email, string $password, string $nickname, string $role = 'user'): void
    {
        // Only the command-line setup script can provision administrators.
        if ($role !== 'user' && !(PHP_SAPI === 'cli' && $role === 'admin')) {
            throw new InvalidArgumentException('Invalid account role.');
        }

        $query = $this->pdo->prepare(
            'INSERT INTO bookverse_users (email, password_hash, nickname, role) VALUES (?, ?, ?, ?)'
        );
        $query->execute([
            $email,
            password_hash($password, PASSWORD_DEFAULT),
            $nickname,
            $role,
        ]);
    }
}
