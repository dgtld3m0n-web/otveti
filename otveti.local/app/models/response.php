<?php
declare(strict_types=1);

namespace App\Models;

use App\Core\Database;

final class Response
{
    public static function save(int $formId, array $data): int
    {
        $stmt = Database::getConnection()->prepare(
            'INSERT INTO responses (form_id, data) VALUES (:fid, :data)'
        );
        $stmt->execute([
            'fid'  => $formId,
            'data' => json_encode($data, JSON_UNESCAPED_UNICODE | JSON_THROW_ON_ERROR),
        ]);
        return (int) Database::getConnection()->lastInsertId();
    }

    public static function allByForm(int $formId): array
    {
        $stmt = Database::getConnection()->prepare(
            'SELECT * FROM responses WHERE form_id = :fid ORDER BY submitted_at DESC'
        );
        $stmt->execute(['fid' => $formId]);
        return $stmt->fetchAll();
    }
}