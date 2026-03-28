<?php

namespace App\Middleware;

use App\Core\View;

class Auth
{
    public static function requireLogin(): void
    {
        if (empty($_SESSION['user_id'])) {
            View::redirect('/login');
        }
    }

    public static function requireHR(): void
    {
        self::requireLogin();
        if (!in_array($_SESSION['role'] ?? '', ['admin', 'hr'])) {
            View::redirect('/dashboard');
        }
    }

    public static function requireAdmin(): void
    {
        self::requireLogin();
        if (($_SESSION['role'] ?? '') !== 'admin') {
            View::redirect('/dashboard');
        }
    }

    public static function id(): int
    {
        return (int) ($_SESSION['user_id'] ?? 0);
    }

    public static function role(): string
    {
        return $_SESSION['role'] ?? '';
    }

    public static function name(): string
    {
        return trim(($_SESSION['nom'] ?? '') . ' ' . ($_SESSION['prenom'] ?? ''));
    }

    public static function isHR(): bool
    {
        return in_array(self::role(), ['admin', 'hr']);
    }

    public static function isAdmin(): bool
    {
        return self::role() === 'admin';
    }
}
