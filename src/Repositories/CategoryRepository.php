<?php

namespace App\Repositories;

use PDO;

class CategoryRepository
{
    public function __construct(private PDO $pdo)
    {
    }

    // TODO: all(): array - all categories, ordered by name
}
