<?php

declare(strict_types=1);

namespace App\Repositories;

use PDO;

class AppointmentRepository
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
    ): array {

        $allowedSorts = [
            'id',
            'appointment_code',
            'patient_name',
            'patient_email',
            'appointment_date',
            'status'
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
                 FROM appointments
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
             FROM appointments
             WHERE
                appointment_code LIKE :code_search
                OR patient_name LIKE :name_search
                OR patient_email LIKE :email_search
             ORDER BY {$sort} {$direction}
             LIMIT :limit
             OFFSET :offset"
        );

        $stmt->bindValue(
            ':code_search',
            '%' . $search . '%'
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
    ): int {

        if ($search === '') {

            return (int) $this->db
                ->query(
                    "SELECT COUNT(*) FROM appointments"
                )
                ->fetchColumn();
        }

        $stmt = $this->db->prepare(
            "SELECT COUNT(*)
             FROM appointments
             WHERE
                appointment_code LIKE :code_search
                OR patient_name LIKE :name_search
                OR patient_email LIKE :email_search"
        );

        $stmt->execute([
            'code_search' => '%' . $search . '%',
            'name_search' => '%' . $search . '%',
            'email_search' => '%' . $search . '%'
        ]);

        return (int) $stmt->fetchColumn();
    }

    public function findById(
        int $id
    ): ?array {

        $stmt = $this->db->prepare(
            "SELECT *
             FROM appointments
             WHERE id = :id"
        );

        $stmt->execute([
            'id' => $id
        ]);

        return $stmt->fetch() ?: null;
    }

    public function create(
        array $data
    ): bool {

        $sql = "
            INSERT INTO appointments
            (
                appointment_code,
                patient_name,
                patient_email,
                appointment_date,
                status,
                note
            )
            VALUES
            (
                :appointment_code,
                :patient_name,
                :patient_email,
                :appointment_date,
                :status,
                :note
            )
        ";

        $stmt = $this->db->prepare($sql);

        return $stmt->execute([
            'appointment_code' => $data['appointment_code'],
            'patient_name' => $data['patient_name'],
            'patient_email' => $data['patient_email'],
            'appointment_date' => $data['appointment_date'],
            'status' => $data['status'],
            'note' => $data['note']
        ]);
    }

    public function update(
        int $id,
        array $data
    ): bool {

        $sql = "
            UPDATE appointments
            SET
                appointment_code = :appointment_code,
                patient_name = :patient_name,
                patient_email = :patient_email,
                appointment_date = :appointment_date,
                status = :status,
                note = :note
            WHERE id = :id
        ";

        $stmt = $this->db->prepare($sql);

        return $stmt->execute([
            'id' => $id,
            'appointment_code' => $data['appointment_code'],
            'patient_name' => $data['patient_name'],
            'patient_email' => $data['patient_email'],
            'appointment_date' => $data['appointment_date'],
            'status' => $data['status'],
            'note' => $data['note']
        ]);
    }

    public function delete(
        int $id
    ): bool {

        $stmt = $this->db->prepare(
            "DELETE
             FROM appointments
             WHERE id = :id"
        );

        return $stmt->execute([
            'id' => $id
        ]);
    }
}