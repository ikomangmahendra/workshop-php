<?php

namespace App\Core;

class Auth
{
    public static function check(): bool
    {
        return isset($_SESSION['user_id']);
    }

    public static function role(): ?string
    {
        return $_SESSION['role'] ?? null;
    }

    public static function requireRole(string $role): bool
    {
        if (self::role() !== $role) {
            http_response_code(403);
            echo View::render('auth/forbidden');
            return false;
        }

        return true;
    }
}
