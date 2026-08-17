<?php

namespace App\Repositories;

use PDO;

class UserRepository
{
    public function __construct(private PDO $pdo)
    {
    }

    // TODO: findByUsername(string $username): ?array

    // TODO: create(string $username, string $passwordHash): int
}
