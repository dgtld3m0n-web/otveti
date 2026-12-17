<?php
declare(strict_types=1);

namespace App\Models;

use App\Core\Database;

final class User
{
    public static function findByEmail(string $email): ?array
    {
        $stmt = Database::getConnection()->prepare('SELECT * FROM users WHERE email = :email');
        $stmt->execute(['email' => $email]);
        return $stmt->fetch() ?: null;
    }

    public static function findById(int $id): ?array
    {
        $stmt = Database::getConnection()->prepare('SELECT * FROM users WHERE id = :id');
        $stmt->execute(['id' => $id]);
        return $stmt->fetch() ?: null;
    }

    public static function create(string $email, string $password): int
    {
        $stmt = Database::getConnection()->prepare(
            'INSERT INTO users (email, password_hash) VALUES (:email, :hash)'
        );
        $stmt->execute([
            'email' => $email,
            'hash'  => password_hash($password, PASSWORD_DEFAULT),
        ]);
        return (int) Database::getConnection()->lastInsertId();
    }
}