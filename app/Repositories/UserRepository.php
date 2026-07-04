<?php

declare(strict_types=1);

namespace App\Repositories;

use PDO;

class UserRepository
{
    public function __construct(
        private PDO $pdo
    ) {
    }

    public function findActiveByEmail(
        string $email
    ): ?array {
        $sql = "
            SELECT
                id,
                name,
                email,
                password_hash,
                role,
                status
            FROM users
            WHERE email = :email
            AND status = 'active'
            LIMIT 1
        ";

        $stmt = $this->pdo->prepare($sql);

        $stmt->execute([
            'email' => $email
        ]);

        $user = $stmt->fetch();

        return $user ?: null;
    }

    public function findById(
        int $id
    ): ?array {
        $stmt = $this->pdo->prepare(
            "
            SELECT *
            FROM users
            WHERE id = :id
            LIMIT 1
            "
        );

        $stmt->execute([
            'id' => $id
        ]);

        $user = $stmt->fetch();

        return $user ?: null;
    }
}