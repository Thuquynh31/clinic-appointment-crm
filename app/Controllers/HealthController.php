<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Core\Database;
use Throwable;

class HealthController
{
    public function index(): void
    {
        header(
            'Content-Type: application/json'
        );

        try {

            $config = require __DIR__
                . '/../../config/database.php';

            (new Database($config))
                ->getConnection();

            echo json_encode([
                'status' => 'ok',
                'database' => 'connected'
            ]);

        } catch (Throwable $e) {

            http_response_code(500);

            echo json_encode([
                'status' => 'error',
                'database' => 'failed',
                'message' => 'Database connection failed.'
            ]);
        }
    }
}