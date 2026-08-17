<?php

namespace App\Controllers;

use App\Core\View;
use App\Database\Connection;
use App\Repositories\UserRepository;

class AuthController
{
    private UserRepository $users;

    public function __construct()
    {
        $this->users = new UserRepository(Connection::get());
    }

    public function showLogin(): void
    {
        echo View::render('auth/login', ['error' => null]);
    }

    public function login(): void
    {
        $user = $this->users->findByUsername($_POST['username'] ?? '');

        if ($user === null || !password_verify($_POST['password'] ?? '', $user['password_hash'])) {
            echo View::render('auth/login', ['error' => 'Invalid username or password.']);
            return;
        }

        $_SESSION['user_id'] = $user['id'];
        $_SESSION['username'] = $user['username'];
        // TODO: also set $_SESSION['role'] = $user['role'];

        header('Location: /products');
    }

    public function logout(): void
    {
        unset($_SESSION['user_id'], $_SESSION['username']);

        header('Location: /products');
    }
}
