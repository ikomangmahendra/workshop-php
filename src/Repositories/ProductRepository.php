<?php

namespace App\Repositories;

use PDO;

class ProductRepository
{
    public function __construct(private PDO $pdo)
    {
    }

    // TODO: all(): array

    // TODO: findByCategory(string $categoryName): array

    // TODO: create(string $name, float $price, int $quantity, ?string $expiryDate, ?int $categoryId): int

    // TODO: updateQuantity(int $id, int $quantity): void

    // TODO: delete(int $id): void
}
