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

    public function find(int $id): ?array
    {
        $stmt = $this->pdo->prepare("SELECT * FROM sales WHERE id = ?");
        $stmt->execute([$id]);
        $row = $stmt->fetch(PDO::FETCH_ASSOC);

        return $row !== false ? $row : null;
    }

    public function items(int $saleId): array
    {
        $stmt = $this->pdo->prepare(
            "SELECT sale_items.*, products.name AS product_name
             FROM sale_items
             JOIN products ON sale_items.product_id = products.id
             WHERE sale_items.sale_id = ?"
        );
        $stmt->execute([$saleId]);

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
}
