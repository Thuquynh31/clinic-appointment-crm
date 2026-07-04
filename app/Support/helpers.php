<?php

declare(strict_types=1);

use App\Support\Response;

function h(?string $value): string
{
    return htmlspecialchars(
        $value ?? '',
        ENT_QUOTES,
        'UTF-8'
    );
}

function e(?string $value): string
{
    return h($value);
}

function flash_set(
    string $key,
    mixed $value
): void {

    $_SESSION['_flash'][$key] = $value;
}

function flash_get(
    string $key,
    mixed $default = null
): mixed {

    $value = $_SESSION['_flash'][$key]
        ?? $default;

    unset($_SESSION['_flash'][$key]);

    return $value;
}

function old(
    string $key,
    string $default = ''
): string {

    return $_SESSION['_old'][$key]
        ?? $default;
}

function errors(
    string $key
): string {

    return $_SESSION['_errors'][$key]
        ?? '';
}

function is_post(): bool
{
    return $_SERVER['REQUEST_METHOD'] === 'POST';
}

function redirect(
    string $path
): void {

    Response::redirect($path);
}

function is_logged_in(): bool
{
    return isset(
        $_SESSION['user_id']
    );
}

function require_login(): void
{
    check_session_timeout();

    if (!is_logged_in()) {

        flash_set(
            'error',
            'Please login first.'
        );

        Response::redirect('/login');
    }
}

function check_session_timeout(): void
{
    $timeout = 900;

    if (
        isset($_SESSION['last_activity'])
        && (
            time() - $_SESSION['last_activity']
        ) > $timeout
    ) {

        $_SESSION = [];

        session_destroy();

        session_start();

        flash_set(
            'error',
            'Session expired. Please login again.'
        );

        Response::redirect('/login');
    }

    $_SESSION['last_activity'] = time();
}

/*
|--------------------------------------------------------------------------
| CSRF Protection
|--------------------------------------------------------------------------
*/

function csrf_token(): string
{
    if (
        empty($_SESSION['_csrf'])
    ) {

        $_SESSION['_csrf'] = bin2hex(
            random_bytes(32)
        );
    }

    return $_SESSION['_csrf'];
}

function verify_csrf(): void
{
    $token = $_POST['_csrf']
        ?? '';

    if (
        !isset($_SESSION['_csrf'])
        || !hash_equals(
            $_SESSION['_csrf'],
            $token
        )
    ) {

        http_response_code(403);

        exit(
            '403 Forbidden - Invalid CSRF Token'
        );
    }
}