<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Support\Response;

class DashboardController
{
    public function index(): void
    {
        require_login();

        Response::view(
            'dashboard',
            [
                'title' => 'Clinic Dashboard',
                'user' => [
                    'name' => $_SESSION['user_name'],
                    'role' => $_SESSION['role'],
                    'login_at' => $_SESSION['login_at']
                ]
            ]
        );
    }

    public function sessionDemo(): void
    {
        require_login();

        Response::json(
            200,
            [
                'session' => $_SESSION
            ]
        );
    }
}