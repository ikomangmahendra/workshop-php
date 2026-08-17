# Session 7 — Reference notes

`database/schema.sql` has been verified to run cleanly against MariaDB
(`SHOW TABLES` reports all four: `categories`, `products`, `sales`,
`sale_items`).

Key points to have caught in your own version:
- `price`, `total`, `unit_price` are all `DECIMAL(10, 2)`, never `FLOAT`
- `sale_items.unit_price` is intentionally separate from `products.price`
- `sale_items` has no `product_name` — that's a normalization violation
- `category_id` and `expiry_date` are nullable (`NULL` means "no category" /
  "not perishable")

You don't need any PHP running yet - this is purely a `.sql` file at this
point. Session 8 is where you'll actually load it into MariaDB.
