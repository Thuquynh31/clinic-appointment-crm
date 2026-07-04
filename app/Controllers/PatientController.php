<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Core\Database;
use App\Repositories\PatientRepository;
use App\Services\PatientService;
use App\Support\Response;

class PatientController
{
    private PatientService $service;

    public function __construct()
    {
        $config = require dirname(__DIR__, 2)
            . '/config/database.php';

        $pdo = (new Database($config))
            ->getConnection();

        $repository = new PatientRepository($pdo);

        $this->service = new PatientService(
            $repository
        );
    }

    public function index(): void
    {
        require_login();

        $data = $this->service
            ->getPatientList($_GET);

        Response::view(
            'patients/index',
            [
                'title' => 'Patient Management'
            ] + $data
        );
    }

    public function create(): void
    {
        require_login();

        Response::view(
            'patients/create',
            [
                'title' => 'Create Patient',
                'old' => $_SESSION['_old'] ?? [],
                'errors' => $_SESSION['_errors'] ?? []
            ]
        );

        unset($_SESSION['_old']);
        unset($_SESSION['_errors']);
    }

    public function store(): void
    {
        require_login();
        verify_csrf();

        $result = $this->service
            ->createPatient($_POST);

        if (!$result['success']) {

            $_SESSION['_old'] = [
                'name' => trim($_POST['name'] ?? ''),
                'email' => trim($_POST['email'] ?? ''),
                'phone' => trim($_POST['phone'] ?? ''),
                'gender' => $_POST['gender'] ?? ''
            ];

            $_SESSION['_errors']
                = $result['errors'] ?? [];

            Response::redirect(
                '/patients/create'
            );

            return;
        }

        unset($_SESSION['_old']);
        unset($_SESSION['_errors']);

        flash_set(
            'success',
            'Patient created successfully.'
        );

        Response::redirect('/patients');
    }

    public function edit(): void
    {
        require_login();

        $patient = $this->service
            ->findPatient(
                (int) ($_GET['id'] ?? 0)
            );

        if (!$patient) {

            Response::notFound();

            return;
        }

        Response::view(
            'patients/edit',
            [
                'title' => 'Edit Patient',
                'patient' => $patient,
                'old' => $_SESSION['_old'] ?? [],
                'errors' => $_SESSION['_errors'] ?? []
            ]
        );

        unset($_SESSION['_old']);
        unset($_SESSION['_errors']);
    }

    public function update(): void
    {
        require_login();
        verify_csrf();

        $id = (int) ($_POST['id'] ?? 0);

        $result = $this->service
            ->updatePatient(
                $id,
                $_POST
            );

        if (!$result['success']) {

            $_SESSION['_old'] = $_POST;

            $_SESSION['_errors']
                = $result['errors'] ?? [];

            Response::redirect(
                '/patients/edit?id=' . $id
            );

            return;
        }

        unset($_SESSION['_old']);
        unset($_SESSION['_errors']);

        flash_set(
            'success',
            'Patient updated successfully.'
        );

        Response::redirect('/patients');
    }

    public function delete(): void
    {
        require_login();
        verify_csrf();

        $this->service->deletePatient(
            (int) ($_POST['id'] ?? 0)
        );

        flash_set(
            'success',
            'Patient deleted successfully.'
        );

        Response::redirect('/patients');
    }
}