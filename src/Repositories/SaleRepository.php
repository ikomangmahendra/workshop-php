<?php

namespace App\Repositories;

use PDO;

class SaleRepository
{
    public function __construct(private PDO $pdo)
    {
    }

    // TODO: create(float $total): int - INSERT INTO sales, return lastInsertId

    // TODO: addItem(int $saleId, int $productId, int $quantity, float $unitPrice): void
}
