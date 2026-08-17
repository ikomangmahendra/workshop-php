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

    // TODO: showLogin(): void
    // TODO: login(): void
    // TODO: logout(): void
}
