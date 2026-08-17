<?php

namespace App\Repositories;

use PDO;

class ReportRepository
{
    public function __construct(private PDO $pdo)
    {
    }

    // TODO: totals(): array - COUNT(*) AS sale_count, COALESCE(SUM(total), 0) AS revenue

    // TODO: salesByDay(): array - GROUP BY DATE(created_at), ORDER BY day DESC

    // TODO: topProducts(int $limit = 5): array - JOIN sale_items+products, GROUP BY product, bindValue for LIMIT
}
