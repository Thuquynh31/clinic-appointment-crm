<?php

declare(strict_types=1);

namespace App\Services;

use App\Repositories\UserRepository;

class AuthService
{
    public function __construct(
        private UserRepository $repository
    ) {
    }

    public function login(
        string $email,
        string $password
    ): array {

        $email = trim($email);

        if (
            $email === ''
            || $password === ''
        ) {

            return [
                'success' => false,
                'message' => 'Email and password are required.'
            ];
        }

        $user = $this->repository
            ->findActiveByEmail($email);

        if (
            !$user
            || !password_verify(
                $password,
                $user['password_hash']
            )
        ) {

            return [
                'success' => false,
                'message' => 'Invalid email or password.'
            ];
        }

        session_regenerate_id(true);

        $_SESSION['user_id']
            = $user['id'];

        $_SESSION['user_name']
            = $user['name'];

        $_SESSION['role']
            = $user['role'];

        $_SESSION['login_at']
            = time();

        $_SESSION['last_activity']
            = time();

        return [
            'success' => true,
            'message' => 'Login successful.'
        ];
    }

    public function logout(): void
    {
        $_SESSION = [];

        if (
            ini_get(
                'session.use_cookies'
            )
        ) {

            $params =
                session_get_cookie_params();

            setcookie(
                session_name(),
                '',
                time() - 42000,
                $params['path'],
                $params['domain'] ?? '',
                $params['secure'],
                $params['httponly']
            );
        }

        session_destroy();
    }

    public function check(): bool
    {
        return isset(
            $_SESSION['user_id']
        );
    }
}