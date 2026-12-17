<?php
declare(strict_types=1);

namespace App\Models;

use App\Core\Database;

final class Form
{
    public static function create(int $userId, string $title, string $description, array $schema): int
    {
        $stmt = Database::getConnection()->prepare(
            'INSERT INTO forms (user_id, title, description, `schema`) VALUES (:uid, :title, :desc, :schema)'
        );
        $stmt->execute([
            'uid'    => $userId,
            'title'  => $title,
            'desc'   => $description,
            'schema' => json_encode($schema, JSON_UNESCAPED_UNICODE | JSON_THROW_ON_ERROR),
        ]);
        return (int) Database::getConnection()->lastInsertId();
    }

    public static function findById(int $id): ?array
    {
        $stmt = Database::getConnection()->prepare('SELECT * FROM forms WHERE id = :id');
        $stmt->execute(['id' => $id]);
        $form = $stmt->fetch();
        if ($form && isset($form['schema'])) {
            $form['schema'] = json_decode($form['schema'], true, 512, JSON_THROW_ON_ERROR);
        }
        return $form ?: null;
    }

    public static function allByUser(int $userId): array
    {
        $stmt = Database::getConnection()->prepare(
            'SELECT id, title, description, status, created_at FROM forms WHERE user_id = :uid ORDER BY created_at DESC'
        );
        $stmt->execute(['uid' => $userId]);
        return $stmt->fetchAll();
    }

    public static function isOwner(int $formId, int $userId): bool
    {
        $stmt = Database::getConnection()->prepare('SELECT 1 FROM forms WHERE id = :id AND user_id = :uid');
        $stmt->execute(['id' => $formId, 'uid' => $userId]);
        return (bool) $stmt->fetchColumn();
    }
}