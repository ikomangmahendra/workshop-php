<?php

namespace App\Repositories;

use PDO;

class UserRepository
{
    public function __construct(private PDO $pdo)
    {
    }

    public function findByUsername(string $username): ?array
    {
        $stmt = $this->pdo->prepare("SELECT * FROM users WHERE username = ?");
        $stmt->execute([$username]);
        $row = $stmt->fetch(PDO::FETCH_ASSOC);

        return $row !== false ? $row : null;
    }

    public function create(string $username, string $passwordHash, string $role = 'cashier'): int
    {
        $stmt = $this->pdo->prepare(
            "INSERT INTO users (username, password_hash, role) VALUES (?, ?, ?)"
        );
        $stmt->execute([$username, $passwordHash, $role]);

        return (int) $this->pdo->lastInsertId();
    }
}
