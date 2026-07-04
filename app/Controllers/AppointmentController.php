<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Core\Database;
use App\Repositories\AppointmentRepository;
use App\Services\AppointmentService;
use App\Support\Response;

class AppointmentController
{
    private AppointmentService $service;

    public function __construct()
    {
        $config = require dirname(__DIR__, 2)
            . '/config/database.php';

        $pdo = (new Database($config))
            ->getConnection();

        $repository = new AppointmentRepository($pdo);

        $this->service = new AppointmentService(
            $repository
        );
    }

    public function index(): void
    {
        require_login();
        

        $data = $this->service
            ->getAppointmentList($_GET);

        Response::view(
            'appointments/index',
            [
                'title' => 'Appointment Management'
            ] + $data
        );
    }

    public function create(): void
    {
        require_login();

        Response::view(
            'appointments/create',
            [
                'title' => 'Create Appointment'
            ]
        );
    }

    public function store(): void
    {
        require_login();
        verify_csrf();

        $result = $this->service
            ->createAppointment($_POST);

        if (!$result['success']) {

            $_SESSION['_errors'] =
                $result['errors'];

            $_SESSION['_old'] =
                $_POST;

            Response::redirect(
                '/appointments/create'
            );

            return;
        }

        unset($_SESSION['_errors']);
        unset($_SESSION['_old']);

        flash_set(
            'success',
            'Appointment created successfully.'
        );

        Response::redirect(
            '/appointments'
        );
    }

    public function edit(): void
    {
        require_login();

        $appointment = $this->service
            ->findAppointment(
                (int) ($_GET['id'] ?? 0)
            );

        if (!$appointment) {

            Response::notFound();

            return;
        }

        Response::view(
            'appointments/edit',
            [
                'title' => 'Edit Appointment',
                'appointment' => $appointment
            ]
        );
    }

    public function update(): void
    {
        require_login();
        verify_csrf();

        $id = (int) ($_POST['id'] ?? 0);

        $result = $this->service
            ->updateAppointment(
                $id,
                $_POST
            );

        if (!$result['success']) {

            $_SESSION['_errors'] =
                $result['errors'];

            $_SESSION['_old'] =
                $_POST;

            Response::redirect(
                '/appointments/edit?id=' . $id
            );

            return;
        }

        unset($_SESSION['_errors']);
        unset($_SESSION['_old']);

        flash_set(
            'success',
            'Appointment updated successfully.'
        );

        Response::redirect(
            '/appointments'
        );
    }

    public function delete(): void
    {
        require_login();
        verify_csrf();

        $this->service->deleteAppointment(
            (int) ($_POST['id'] ?? 0)
        );

        flash_set(
            'success',
            'Appointment deleted successfully.'
        );

        Response::redirect(
            '/appointments'
        );
    }
}