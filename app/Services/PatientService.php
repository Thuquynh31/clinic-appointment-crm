<?php

declare(strict_types=1);

namespace App\Services;

use App\Repositories\PatientRepository;
use PDOException;

class PatientService
{
    public function __construct(
        private PatientRepository $repository
    ) {
    }
    public function getPatientList(
        array $query
    ): array {

        $search = trim(
            $query['search'] ?? ''
        );

        $sort = $query['sort']
            ?? 'id';

        $direction =
            $query['direction']
            ?? 'DESC';

        $limit = 5;

        $totalPatients = $this->repository
            ->countAll($search);

        $totalPages = max(
            1,
            (int) ceil(
                $totalPatients / $limit
            )
        );

        $page = max(
            1,
            min(
                (int) (
                    $query['page']
                    ?? 1
                ),
                $totalPages
            )
        );

        $offset = (
            $page - 1
        ) * $limit;

        $patients = $this->repository
            ->getAll(
                $search,
                $limit,
                $offset,
                $sort,
                $direction
            );

        return [
            'patients' => $patients,
            'search' => $search,
            'page' => $page,
            'totalPages' => $totalPages,
            'sort' => $sort,
            'direction' => $direction
        ];
    }

    public function createPatient(
        array $data
    ): array {

        $errors = [];

        $data['name'] = trim(
            $data['name'] ?? ''
        );

        $data['email'] = trim(
            $data['email'] ?? ''
        );

        $data['phone'] = trim(
            $data['phone'] ?? ''
        );

        $data['gender'] =
            $data['gender'] ?? '';

        if ($data['name'] === '') {
            $errors['name'] =
                'Name is required.';
        }

        if ($data['email'] === '') {
            $errors['email'] =
                'Email is required.';
        } elseif (
            !filter_var(
                $data['email'],
                FILTER_VALIDATE_EMAIL
            )
        ) {
            $errors['email'] =
                'Invalid email format.';
        }

        if ($data['phone'] === '') {
            $errors['phone'] =
                'Phone is required.';
        }

        if (
            !in_array(
                $data['gender'],
                ['Male', 'Female'],
                true
            )
        ) {
            $errors['gender'] =
                'Gender is required.';
        }

        $spamError =
            $this->checkSpam($data);

        if ($spamError !== null) {
            $errors['spam'] = $spamError;
        }

        if (!empty($errors)) {

            return [
                'success' => false,
                'errors' => $errors
            ];
        }

        try {

            $this->repository
                ->create($data);

            return [
                'success' => true
            ];

        } catch (PDOException $e) {

            if (
                $e->getCode() === '23000'
            ) {

                return [
                    'success' => false,
                    'errors' => [
                        'email' =>
                            'Email already exists.'
                    ]
                ];
            }

            throw $e;
        }
    }

    public function updatePatient(
        int $id,
        array $data
    ): array {

        try {

            $this->repository
                ->update(
                    $id,
                    $data
                );

            return [
                'success' => true
            ];

        } catch (PDOException $e) {

            if (
                $e->getCode() === '23000'
            ) {

                return [
                    'success' => false,
                    'errors' => [
                        'email' =>
                            'Email already exists.'
                    ]
                ];
            }

            throw $e;
        }
    }

    public function deletePatient(
        int $id
    ): void {

        $this->repository
            ->delete($id);
    }

    public function findPatient(
        int $id
    ): ?array {

        return $this->repository
            ->findById($id);
    }

    private function checkSpam(
        array $data
    ): ?string {

        if (
            !empty(
                $data['website']
                ?? ''
            )
        ) {

            return 'Spam detected.';
        }

        if (
            isset($_SESSION['last_submit'])
            && (
                time()
                - $_SESSION['last_submit']
            ) < 5
        ) {

            return
                'Please wait 5 seconds before submitting again.';
        }

        $_SESSION['last_submit']
            = time();

        return null;
    }
}