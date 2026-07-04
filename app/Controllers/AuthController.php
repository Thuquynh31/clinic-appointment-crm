<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Core\Database;
use App\Repositories\UserRepository;
use App\Services\AuthService;
use App\Support\Response;

class AuthController
{
    private AuthService $service;

    public function __construct()
    {
        $config = require dirname(__DIR__, 2)
            . '/config/database.php';

        $pdo = (new Database($config))
            ->getConnection();

        $repository = new UserRepository($pdo);

        $this->service = new AuthService(
            $repository
        );
    }

    public function login(): void
    {
        Response::view(
            'auth/login',
            [
                'title' => 'Clinic Login',
                'old' => $_SESSION['_old'] ?? []
            ]
        );
    }

    public function handleLogin(): void
    {
        verify_csrf();

        $email = trim(
            $_POST['email'] ?? ''
        );

        $password = trim(
            $_POST['password'] ?? ''
        );

        $result = $this->service
            ->login(
                $email,
                $password
            );

        if (!$result['success']) {

            $_SESSION['_old'] = [
                'email' => $email
            ];

            flash_set(
                'error',
                $result['message']
            );

            Response::redirect('/login');

            return;
        }

        unset($_SESSION['_old']);

        flash_set(
            'success',
            'Login successful.'
        );

        Response::redirect('/dashboard');
    }

    public function logout(): void
    {
        verify_csrf();

        $this->service->logout();

        flash_set(
            'success',
            'Logged out successfully.'
        );

        Response::redirect('/login');
    }
}