<?php

declare(strict_types=1);

namespace App\Support;

class Response
{
    public static function view(
        string $view,
        array $data = [],
        int $status = 200
    ): void {

        http_response_code($status);

        header(
            'Content-Type: text/html; charset=UTF-8'
        );

        extract(
            $data,
            EXTR_SKIP
        );

        $old = $_SESSION['_old'] ?? [];

        $errors = $_SESSION['_errors'] ?? [];

        unset($_SESSION['_old']);

        unset($_SESSION['_errors']);

        $viewPath = dirname(__DIR__, 2)
            . '/views/'
            . $view
            . '.php';

        if (!file_exists($viewPath)) {

            self::notFound();

            return;
        }

        ob_start();

        require $viewPath;

        $content = ob_get_clean();

        $layoutPath = dirname(__DIR__, 2)
            . '/views/layouts/main.php';

        if (file_exists($layoutPath)) {

            require $layoutPath;

        } else {

            echo $content;
        }

        exit;
    }

    public static function json(
        int $status,
        array $data
    ): void {

        http_response_code($status);

        header(
            'Content-Type: application/json; charset=UTF-8'
        );

        echo json_encode(
            $data,
            JSON_UNESCAPED_UNICODE
            | JSON_PRETTY_PRINT
        );

        exit;
    }

    public static function redirect(
        string $url,
        int $status = 302
    ): void {

        http_response_code($status);

        header(
            'Location: ' . $url
        );

        exit;
    }

    public static function text(
        int $status,
        string $message
    ): void {

        http_response_code($status);

        header(
            'Content-Type: text/plain; charset=UTF-8'
        );

        echo $message;

        exit;
    }

    public static function notFound(): void
    {
        self::view(
            'errors/404',
            [],
            404
        );
    }

    public static function methodNotAllowed(
        array $allowedMethods = []
    ): void {

        if (!empty($allowedMethods)) {

            header(
                'Allow: '
                . implode(
                    ', ',
                    $allowedMethods
                )
            );
        }

        self::view(
            'errors/405',
            [],
            405
        );
    }

    public static function serverError(): void
    {
        self::view(
            'errors/500',
            [],
            500
        );
    }
}