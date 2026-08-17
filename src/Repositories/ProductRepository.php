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

    public function allWithCategoryNames(): array
    {
        return $this->pdo->query(
            "SELECT products.*, categories.name AS category_name
             FROM products
             LEFT JOIN categories ON products.category_id = categories.id
             ORDER BY products.name"
        )->fetchAll(PDO::FETCH_ASSOC);
    }

    public function find(int $id): ?array
    {
        $stmt = $this->pdo->prepare(
            "SELECT products.*, categories.name AS category_name
             FROM products
             LEFT JOIN categories ON products.category_id = categories.id
             WHERE products.id = ?"
        );
        $stmt->execute([$id]);
        $row = $stmt->fetch(PDO::FETCH_ASSOC);

        return $row !== false ? $row : null;
    }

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

    public function update(
        int $id,
        string $name,
        float $price,
        int $quantity,
        ?string $expiryDate,
        ?int $categoryId,
    ): void {
        $stmt = $this->pdo->prepare(
            "UPDATE products
             SET name = ?, price = ?, quantity = ?, expiry_date = ?, category_id = ?
             WHERE id = ?"
        );
        $stmt->execute([$name, $price, $quantity, $expiryDate, $categoryId, $id]);
    }

    public function updateQuantity(int $id, int $quantity): void
    {
        $stmt = $this->pdo->prepare("UPDATE products SET quantity = ? WHERE id = ?");
        $stmt->execute([$quantity, $id]);
    }

    public function decrementQuantity(int $id, int $amount): void
    {
        $stmt = $this->pdo->prepare("UPDATE products SET quantity = quantity - ? WHERE id = ?");
        $stmt->execute([$amount, $id]);
    }

    public function delete(int $id): void
    {
        $stmt = $this->pdo->prepare("DELETE FROM products WHERE id = ?");
        $stmt->execute([$id]);
    }
}
