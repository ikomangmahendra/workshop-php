<?php

namespace App\Repositories;

use PDO;

class ProductRepository
{
    public function __construct(private PDO $pdo)
    {
    }

    public function all(): array
    {
        return $this->pdo->query("SELECT * FROM products")->fetchAll(PDO::FETCH_ASSOC);
    }

    public function findByCategory(string $categoryName): array
    {
        $stmt = $this->pdo->prepare(
            "SELECT products.*
             FROM products
             JOIN categories ON products.category_id = categories.id
             WHERE categories.name = ?"
        );
        $stmt->execute([$categoryName]);

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    // TODO: allWithCategoryNames(): array - all products LEFT JOINed with categories

    // TODO: find(int $id): ?array - one product by id, same join, null if not found

    public function create(
        string $name,
        float $price,
        int $quantity,
        ?string $expiryDate = null,
        ?int $categoryId = null,
    ): int {
        $stmt = $this->pdo->prepare(
            "INSERT INTO products (name, price, quantity, expiry_date, category_id)
             VALUES (?, ?, ?, ?, ?)"
        );
        $stmt->execute([$name, $price, $quantity, $expiryDate, $categoryId]);

        return (int) $this->pdo->lastInsertId();
    }

    public function updateQuantity(int $id, int $quantity): void
    {
        $stmt = $this->pdo->prepare("UPDATE products SET quantity = ? WHERE id = ?");
        $stmt->execute([$quantity, $id]);
    }

    public function delete(int $id): void
    {
        $stmt = $this->pdo->prepare("DELETE FROM products WHERE id = ?");
        $stmt->execute([$id]);
    }
}
