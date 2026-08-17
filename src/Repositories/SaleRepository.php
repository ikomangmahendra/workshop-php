<?php

namespace App\Repositories;

use PDO;

class SaleRepository
{
    public function __construct(private PDO $pdo)
    {
    }

    public function create(float $total): int
    {
        $stmt = $this->pdo->prepare("INSERT INTO sales (total) VALUES (?)");
        $stmt->execute([$total]);

        return (int) $this->pdo->lastInsertId();
    }

    public function addItem(int $saleId, int $productId, int $quantity, float $unitPrice): void
    {
        $stmt = $this->pdo->prepare(
            "INSERT INTO sale_items (sale_id, product_id, quantity, unit_price) VALUES (?, ?, ?, ?)"
        );
        $stmt->execute([$saleId, $productId, $quantity, $unitPrice]);
    }

    // TODO: find(int $id): ?array - one sale by id, null if not found

    // TODO: items(int $saleId): array - sale_items JOINed with products for product_name
}
