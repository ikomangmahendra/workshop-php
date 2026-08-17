# Session 8 — SQL Fundamentals & Database Setup

## Goal

Actually create the schema from Session 7 in MariaDB, fill it with sample
data, and get comfortable with basic SQL — all directly in a database
client, no PHP yet.

## Concepts

You already have a `pos_app` database from Session 0. This session, you'll
put real tables and data in it and practice the four basic SQL operations
(often called **CRUD**: Create, Read, Update, Delete):

```sql
-- Create
INSERT INTO categories (name) VALUES ('Drinks');

-- Read
SELECT * FROM categories;
SELECT name, price FROM products WHERE quantity > 0;

-- Update
UPDATE products SET quantity = quantity - 1 WHERE id = 3;

-- Delete
DELETE FROM products WHERE id = 7;
```

**Joins** — pulling related data from more than one table at once. This is
the entire point of splitting data into `categories`/`products`/etc. instead
of one giant table:

```sql
SELECT products.name, products.price, categories.name AS category_name
FROM products
JOIN categories ON products.category_id = categories.id;
```

This reads as: "for each product, also grab the name of the category it
belongs to, matching on `category_id = id`."

## Exercise

Use Laragon's HeidiSQL (or the `mysql` command-line client) connected to
your `pos_app` database.

1. **Load the schema** you wrote in Session 7:
   ```bash
   mysql -u root -p pos_app < database/schema.sql
   ```
   (adjust `-u`/`-p` to your actual credentials). Confirm with `SHOW TABLES;`
   that all four tables exist.

2. **Write `database/seed.sql`** with sample data for a small canteen-style
   store:
   - At least 3 categories (e.g. Drinks, Snacks, Stationery)
   - At least 8 products spread across those categories, with realistic
     prices and quantities, and **at least one** with a non-null
     `expiry_date`

   Load it:
   ```bash
   mysql -u root -p pos_app < database/seed.sql
   ```

3. **Practice queries** — run each of these directly in HeidiSQL/`mysql` and
   note what each returns:
   - All products, cheapest first (`ORDER BY price ASC`)
   - All products in one specific category, using a `JOIN`
   - All products with `quantity < 5` (a "low stock" report)
   - Manually `INSERT` one row into `sales` (pick any `total`), then
     `INSERT` two or three matching rows into `sale_items` referencing that
     sale's `id` and real `product_id`s
   - A `JOIN` across `sales`, `sale_items`, and `products` that reconstructs
     a full receipt for the sale you just inserted (product name, quantity,
     unit price, per-line subtotal)

## Self-check

- [ ] `SHOW TABLES;` in `pos_app` lists `categories`, `products`, `sales`,
      `sale_items`
- [ ] `SELECT COUNT(*) FROM products;` returns at least 8
- [ ] Your low-stock query correctly excludes products with `quantity >= 5`
- [ ] Your receipt-reconstruction `JOIN` shows the correct product names and
      a subtotal (`quantity * unit_price`) for each line, matching the sale
      you manually inserted

Compare against `session-08-end`, then move on to [Session 9](session-09.md).
