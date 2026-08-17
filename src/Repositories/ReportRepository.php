<?php

namespace App\Repositories;

use PDO;

class ReportRepository
{
    public function __construct(private PDO $pdo)
    {
    }

    public function totals(): array
    {
        return $this->pdo->query(
            "SELECT COUNT(*) AS sale_count, COALESCE(SUM(total), 0) AS revenue FROM sales"
        )->fetch(PDO::FETCH_ASSOC);
    }

    public function salesByDay(): array
    {
        return $this->pdo->query(
            "SELECT DATE(created_at) AS day, COUNT(*) AS sale_count, SUM(total) AS revenue
             FROM sales
             GROUP BY DATE(created_at)
             ORDER BY day DESC"
        )->fetchAll(PDO::FETCH_ASSOC);
    }

    public function topProducts(int $limit = 5): array
    {
        $stmt = $this->pdo->prepare(
            "SELECT products.name,
                    SUM(sale_items.quantity) AS total_quantity,
                    SUM(sale_items.quantity * sale_items.unit_price) AS total_revenue
             FROM sale_items
             JOIN products ON sale_items.product_id = products.id
             GROUP BY products.id, products.name
             ORDER BY total_quantity DESC
             LIMIT ?"
        );
        $stmt->bindValue(1, $limit, PDO::PARAM_INT);
        $stmt->execute();

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
}
