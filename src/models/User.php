<?php

declare(strict_types=1);

final class User
{
    public static function findById(int $id): ?array
    {
        return self::find('SELECT * FROM users WHERE id = ?', $id);
    }

    public static function findByUsername(string $username): ?array
    {
        return self::find('SELECT * FROM users WHERE username = ?', $username);
    }

    public static function findByEmail(string $email): ?array
    {
        return self::find('SELECT * FROM users WHERE email = ?', $email);
    }

    public static function findByResetToken(string $token): ?array
    {
        return self::find(
            'SELECT * FROM users WHERE reset_token_hash = ? AND reset_expires_at > NOW()',
            hash('sha256', $token)
        );
    }

    public static function create(string $username, string $email, string $password): ?int
    {
        $statement = self::runUnique(
            'INSERT INTO users (username, email, password_hash) VALUES (?, ?, ?)',
            $username,
            $email,
            password_hash($password, PASSWORD_DEFAULT)
        );

        return $statement === null ? null : (int) Database::get()->lastInsertId();
    }

    public static function newConfirmToken(int $id, ?string $newEmail = null): string
    {
        $token = bin2hex(random_bytes(32));
        Database::run(
            'UPDATE users SET confirm_token_hash = ?, pending_email = ? WHERE id = ?',
            hash('sha256', $token),
            $newEmail,
            $id
        );

        return $token;
    }

    public static function confirm(string $token): bool
    {
        $statement = self::runUnique(
            'UPDATE users SET is_confirmed = TRUE, confirm_token_hash = NULL,
                    email = COALESCE(pending_email, email), pending_email = NULL
             WHERE confirm_token_hash = ?',
            hash('sha256', $token)
        );

        return $statement !== null && $statement->rowCount() === 1;
    }

    public static function newResetToken(int $id): string
    {
        $token = bin2hex(random_bytes(32));
        Database::run(
            'UPDATE users SET reset_token_hash = ?, reset_expires_at = NOW() + INTERVAL 1 HOUR WHERE id = ?',
            hash('sha256', $token),
            $id
        );

        return $token;
    }

    public static function setUsername(int $id, string $username): bool
    {
        return self::runUnique('UPDATE users SET username = ? WHERE id = ?', $username, $id) !== null;
    }

    public static function setNotifyComments(int $id, bool $notify): void
    {
        Database::run('UPDATE users SET notify_comments = ? WHERE id = ?', (int) $notify, $id);
    }

    public static function setPassword(int $id, string $password): void
    {
        Database::run(
            'UPDATE users SET password_hash = ?, reset_token_hash = NULL, reset_expires_at = NULL, pending_email = NULL
             WHERE id = ?',
            password_hash($password, PASSWORD_DEFAULT),
            $id
        );
    }

    private static function find(string $sql, string|int $value): ?array
    {
        return Database::run($sql, $value)->fetch() ?: null;
    }

    private static function runUnique(string $sql, string|int|null ...$values): ?PDOStatement
    {
        try {
            return Database::run($sql, ...$values);
        } catch (PDOException $e) {
            if ($e->getCode() === '23000') {
                return null;
            }
            throw $e;
        }
    }
}
