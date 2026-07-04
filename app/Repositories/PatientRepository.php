<?php

declare(strict_types=1);

namespace App\Repositories;

use PDO;

class PatientRepository
{
    public function __construct(
        private PDO $db
    ) {
    }

    public function getAll(
        string $search = '',
        int $limit = 5,
        int $offset = 0,
        string $sort = 'id',
        string $direction = 'DESC'
    ): array
    {
        $allowedSorts = [
            'id',
            'name',
            'email',
            'phone',
            'gender'
        ];

        $allowedDirections = [
            'ASC',
            'DESC'
        ];

        if (!in_array($sort, $allowedSorts, true)) {
            $sort = 'id';
        }

        $direction = strtoupper($direction);

        if (!in_array($direction, $allowedDirections, true)) {
            $direction = 'DESC';
        }

        if ($search === '') {

            $stmt = $this->db->prepare(
                "SELECT *
                 FROM patients
                 ORDER BY {$sort} {$direction}
                 LIMIT :limit
                 OFFSET :offset"
            );

            $stmt->bindValue(
                ':limit',
                $limit,
                PDO::PARAM_INT
            );

            $stmt->bindValue(
                ':offset',
                $offset,
                PDO::PARAM_INT
            );

            $stmt->execute();

            return $stmt->fetchAll();
        }

        $stmt = $this->db->prepare(
            "SELECT *
             FROM patients
             WHERE
                name LIKE :name_search
                OR email LIKE :email_search
             ORDER BY {$sort} {$direction}
             LIMIT :limit
             OFFSET :offset"
        );

        $stmt->bindValue(
            ':name_search',
            '%' . $search . '%'
        );

        $stmt->bindValue(
            ':email_search',
            '%' . $search . '%'
        );

        $stmt->bindValue(
            ':limit',
            $limit,
            PDO::PARAM_INT
        );

        $stmt->bindValue(
            ':offset',
            $offset,
            PDO::PARAM_INT
        );

        $stmt->execute();

        return $stmt->fetchAll();
    }

    public function countAll(
        string $search = ''
    ): int
    {
        if ($search === '') {

            return (int) $this->db
                ->query(
                    "SELECT COUNT(*) FROM patients"
                )
                ->fetchColumn();
        }

        $stmt = $this->db->prepare(
            "SELECT COUNT(*)
             FROM patients
             WHERE
                name LIKE :name_search
                OR email LIKE :email_search"
        );

        $stmt->execute([
            'name_search' => '%' . $search . '%',
            'email_search' => '%' . $search . '%'
        ]);

        return (int) $stmt->fetchColumn();
    }

    public function create(array $data): bool
    {
        $sql = "
            INSERT INTO patients
            (
                name,
                email,
                phone,
                gender
            )
            VALUES
            (
                :name,
                :email,
                :phone,
                :gender
            )
        ";

        $stmt = $this->db->prepare($sql);

        return $stmt->execute([
            'name' => $data['name'],
            'email' => $data['email'],
            'phone' => $data['phone'],
            'gender' => $data['gender']
        ]);
    }

    public function findById(int $id): ?array
    {
        $stmt = $this->db->prepare(
            "SELECT *
             FROM patients
             WHERE id = :id"
        );

        $stmt->execute([
            'id' => $id
        ]);

        return $stmt->fetch() ?: null;
    }

    public function update(
        int $id,
        array $data
    ): bool
    {
        $sql = "
            UPDATE patients
            SET
                name = :name,
                email = :email,
                phone = :phone,
                gender = :gender
            WHERE id = :id
        ";

        $stmt = $this->db->prepare($sql);

        return $stmt->execute([
            'id' => $id,
            'name' => $data['name'],
            'email' => $data['email'],
            'phone' => $data['phone'],
            'gender' => $data['gender']
        ]);
    }

    public function delete(int $id): bool
    {
        $stmt = $this->db->prepare(
            "DELETE FROM patients
             WHERE id = :id"
        );

        return $stmt->execute([
            'id' => $id
        ]);
    }
}