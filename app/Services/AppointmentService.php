<?php

declare(strict_types=1);

namespace App\Services;

use App\Repositories\AppointmentRepository;
use PDOException;

class AppointmentService
{
    public function __construct(
        private AppointmentRepository $repository
    ) {
    }

    public function getAppointmentList(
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

        $totalAppointments =
            $this->repository
                ->countAll(
                    $search
                );

        $totalPages = max(
            1,
            (int) ceil(
                $totalAppointments / $limit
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

        $appointments =
            $this->repository
                ->getAll(
                    $search,
                    $limit,
                    $offset,
                    $sort,
                    $direction
                );

        return [
            'appointments' => $appointments,
            'search' => $search,
            'page' => $page,
            'totalPages' => $totalPages,
            'sort' => $sort,
            'direction' => $direction
        ];
    }

    public function createAppointment(
        array $data
    ): array {

        $errors = [];

        $data['appointment_code'] = trim(
            $data['appointment_code'] ?? ''
        );

        $data['patient_name'] = trim(
            $data['patient_name'] ?? ''
        );

        $data['patient_email'] = trim(
            $data['patient_email'] ?? ''
        );

        $data['appointment_date'] =
            $data['appointment_date'] ?? '';

        $data['status'] =
            $data['status'] ?? '';

        $data['note'] = trim(
            $data['note'] ?? ''
        );

        if ($data['appointment_code'] === '') {
            $errors['appointment_code'] =
                'Appointment code is required.';
        }

        if ($data['patient_name'] === '') {
            $errors['patient_name'] =
                'Patient name is required.';
        }

        if ($data['patient_email'] === '') {

            $errors['patient_email'] =
                'Email is required.';

        } elseif (
            !filter_var(
                $data['patient_email'],
                FILTER_VALIDATE_EMAIL
            )
        ) {

            $errors['patient_email'] =
                'Invalid email format.';
        }

        if ($data['appointment_date'] === '') {
            $errors['appointment_date'] =
                'Appointment date is required.';
        }

        if (
            !in_array(
                $data['status'],
                [
                    'pending',
                    'scheduled',
                    'completed',
                    'cancelled'
                ],
                true
            )
        ) {

            $errors['status'] =
                'Status is required.';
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

        } catch (
            PDOException $e
        ) {

            if (
                $e->getCode() === '23000'
            ) {

                return [
                    'success' => false,
                    'errors' => [
                        'appointment_code' =>
                            'Appointment code already exists.'
                    ]
                ];
            }

            /*throw $e;*/
            die(
                $e->getCode()
                . '<br>'
                . $e->getMessage()
            );
        }
    }

    public function updateAppointment(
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

        } catch (
            PDOException $e
        ) {

            if (
                $e->getCode() === '23000'
            ) {

                return [
                    'success' => false,
                    'errors' => [
                        'appointment_code' =>
                            'Appointment code already exists.'
                    ]
                ];
            }

            throw $e;
        }
    }

    public function deleteAppointment(
        int $id
    ): void {

        $this->repository
            ->delete($id);
    }

    public function findAppointment(
        int $id
    ): ?array {

        return $this->repository
            ->findById($id);
    }

    private function checkSpam(
        array $data
    ): ?string {

        if (
            !empty($data['website'] ?? '')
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

            return 'Please wait 5 seconds before submitting again.';
        }

        $_SESSION['last_submit']
            = time();

        return null;
    }
}