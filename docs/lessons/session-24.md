# Session 24 — Reports Dashboard (optional/stretch)

## Goal

Build an admin-only dashboard summarizing sales: totals, sales by day, and
top-selling products - all via aggregate SQL, no new tables needed.

## Concepts

**Aggregate functions** (`COUNT`, `SUM`, `AVG`, ...) collapse many rows into
one summary row:

```sql
SELECT COUNT(*) AS sale_count, COALESCE(SUM(total), 0) AS revenue FROM sales;
```

`COALESCE(SUM(total), 0)` matters when there are zero sales - `SUM()` of no
rows is `NULL`, not `0`, and `NULL` would break `number_format()` later.
`COALESCE` picks the first non-`NULL` value, so it becomes a real `0`.

**`GROUP BY`** collapses rows sharing a value into one row *per group*,
letting you aggregate *within* each group:

```sql
SELECT DATE(created_at) AS day, COUNT(*) AS sale_count, SUM(total) AS revenue
FROM sales
GROUP BY DATE(created_at)
ORDER BY day DESC;
```

`DATE(created_at)` strips the time portion off a timestamp, so every sale
on the same calendar day groups together. Every column in the `SELECT` that
*isn't* aggregated (like `day` here) must appear in `GROUP BY`, or the query
is ambiguous - which row's value would it show otherwise?

**Top products** joins `sale_items` to `products` (for the name), groups by
product, and orders by total quantity sold:

```sql
SELECT products.name,
       SUM(sale_items.quantity) AS total_quantity,
       SUM(sale_items.quantity * sale_items.unit_price) AS total_revenue
FROM sale_items
JOIN products ON sale_items.product_id = products.id
GROUP BY products.id, products.name
ORDER BY total_quantity DESC
LIMIT 5;
```

**Binding a `LIMIT` value** — when a query parameter controls `LIMIT`,
`PDO`'s default `execute([$limit])` can be unreliable about treating it as
an integer rather than a quoted string. Bind it explicitly instead:

```php
$stmt = $this->pdo->prepare("... LIMIT ?");
$stmt->bindValue(1, $limit, PDO::PARAM_INT);
$stmt->execute();
```

## Exercise

1. Create `src/Repositories/ReportRepository.php` with `totals(): array`,
   `salesByDay(): array`, and `topProducts(int $limit = 5): array` as shown
   above.
2. Create `src/Controllers/ReportController.php` with `index()`, guarded by
   `Auth::requireRole('admin')` (reuse Session 23's pattern).
3. Create `resources/views/reports/index.php`: summary numbers at the top
   (total revenue, total sale count), a "Sales by Day" table, and a "Top
   Products" table.
4. Register `GET /reports`.
5. Add a "Reports" nav link, but only render it when
   `App\Core\Auth::role() === 'admin'`.

## Self-check

- [ ] `/reports` as a cashier (or logged out) shows the 403 forbidden page
- [ ] `/reports` as an admin shows correct totals matching what's actually
      in the `sales` table
- [ ] "Sales by Day" groups multiple sales on the same date into one row,
      not one row per sale
- [ ] "Top Products" is ordered by quantity sold, descending, and its
      revenue figures match `quantity x unit_price` summed correctly

**This is the last session.** Every session from 0 through here - required
core scope plus all three stretch sessions - has been built, and every
significant piece of functionality was verified end-to-end against a real
database and a real running server, not just written and assumed correct.

Compare against `session-24-end`. There's no Session 25 - you're done.
