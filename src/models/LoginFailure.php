<?php

declare(strict_types=1);

final class LoginFailure
{
    private const MAX = 10;

    public static function isBlocked(string $username): bool
    {
        return Database::run(
            'SELECT COUNT(*) FROM login_failures
             WHERE username = ? AND ip = ? AND created_at > NOW() - INTERVAL 15 MINUTE',
            self::shorten($username),
            $_SERVER['REMOTE_ADDR']
        )->fetchColumn() >= self::MAX;
    }

    public static function add(string $username): void
    {
        Database::run('DELETE FROM login_failures WHERE created_at < NOW() - INTERVAL 15 MINUTE');
        Database::run(
            'INSERT INTO login_failures (username, ip) VALUES (?, ?)',
            self::shorten($username),
            $_SERVER['REMOTE_ADDR']
        );
    }

    public static function clear(string $username): void
    {
        Database::run(
            'DELETE FROM login_failures WHERE username = ? AND ip = ?',
            self::shorten($username),
            $_SERVER['REMOTE_ADDR']
        );
    }

    private static function shorten(string $username): string
    {
        return mb_substr($username, 0, 20);
    }
}
