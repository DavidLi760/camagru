<?php

declare(strict_types=1);

final class Image
{
    public const PER_PAGE = 6;

    private const SELECT = 'SELECT images.*, users.username,
            (SELECT COUNT(*) FROM likes WHERE image_id = images.id) AS like_count,
            (SELECT COUNT(*) FROM comments WHERE image_id = images.id) AS comment_count,
            EXISTS (SELECT 1 FROM likes WHERE image_id = images.id AND user_id = ?) AS liked
        FROM images JOIN users ON users.id = images.user_id';

    private const FOLDER = __DIR__ . '/../../uploads/';

    public static function create(int $userId, GdImage $picture): void
    {
        $filename = bin2hex(random_bytes(16)) . '.jpg';

        if (!imagejpeg($picture, self::FOLDER . $filename, 90)) {
            throw new RuntimeException("Impossible d'enregistrer l'image");
        }

        try {
            Database::run('INSERT INTO images (user_id, filename) VALUES (?, ?)', $userId, $filename);
        } catch (PDOException $e) {
            unlink(self::FOLDER . $filename);
            throw $e;
        }
    }

    public static function count(): int
    {
        return (int) Database::run('SELECT COUNT(*) FROM images')->fetchColumn();
    }

    public static function findPage(int $page, ?int $viewerId): array
    {
        $limit = self::PER_PAGE;
        $offset = ($page - 1) * self::PER_PAGE;

        return Database::run(
            self::SELECT . " ORDER BY images.created_at DESC, images.id DESC LIMIT $limit OFFSET $offset",
            $viewerId
        )->fetchAll();
    }

    public static function find(int $id, ?int $viewerId): ?array
    {
        return Database::run(self::SELECT . ' WHERE images.id = ?', $viewerId, $id)->fetch() ?: null;
    }

    public static function toggleLike(int $id, int $userId): void
    {
        $removed = Database::run('DELETE FROM likes WHERE image_id = ? AND user_id = ?', $id, $userId)->rowCount();

        if ($removed === 0) {
            Database::run('INSERT IGNORE INTO likes (image_id, user_id) VALUES (?, ?)', $id, $userId);
        }
    }

    public static function comments(int $id): array
    {
        return Database::run(
            'SELECT comments.content, comments.created_at, users.username
             FROM comments JOIN users ON users.id = comments.user_id
             WHERE image_id = ? ORDER BY comments.id',
            $id
        )->fetchAll();
    }

    public static function addComment(int $id, int $userId, string $content): void
    {
        Database::run('INSERT INTO comments (image_id, user_id, content) VALUES (?, ?, ?)', $id, $userId, $content);
    }

    public static function findByUser(int $userId): array
    {
        return Database::run(
            'SELECT id, filename, created_at FROM images WHERE user_id = ? ORDER BY created_at DESC, id DESC',
            $userId
        )->fetchAll();
    }

    public static function delete(int $id, int $userId): bool
    {
        $image = Database::run('SELECT filename FROM images WHERE id = ? AND user_id = ?', $id, $userId)->fetch();

        if ($image === false) {
            return false;
        }

        Database::run('DELETE FROM images WHERE id = ? AND user_id = ?', $id, $userId);
        if (is_file(self::FOLDER . $image['filename'])) {
            unlink(self::FOLDER . $image['filename']);
        }

        return true;
    }
}
