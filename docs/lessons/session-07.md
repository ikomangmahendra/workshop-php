# Session 7 — Designing the POS Database

## Goal

Design the database schema for the POS app on paper (well, in SQL) before
writing a single line of PDO code. No PHP this session — this is entirely
about data modeling.

## Concepts

**Why design first?** Getting the schema wrong is expensive to fix later —
every feature from here on reads and writes this data. Better to think it
through now.

**Entities for a POS**: what "things" does a point-of-sale system need to
remember?

- **Categories** — groups products (e.g. "Drinks", "Snacks")
- **Products** — what you sell: name, price, quantity in stock, optional
  expiry date, which category it belongs to
- **Sales** — a completed transaction/receipt: when it happened, the total
- **Sale items** — the line items of a specific sale: which product, how
  many, at what price *at the time of sale*

Note there's no separate "inventory" table — stock level is just the
`quantity` column on `products`. A dedicated stock-ledger table (recording
every individual stock movement) is a real thing real POS systems do, but
it's more than this course needs; decrementing `products.quantity` directly
is enough for our scope.

**Relationships** (this is the ER diagram, in text form):

```
categories (1) ──< (many) products
products   (1) ──< (many) sale_items
sales      (1) ──< (many) sale_items
```

- One category has many products; each product belongs to (at most) one
  category
- One sale has many sale_items (one per distinct product purchased)
- One product can appear in many sale_items (across many different sales)
- `sale_items` is the "join" between `sales` and `products` — it's *not* a
  simple many-to-many join table though, because it also carries its own
  data (`quantity`, `unit_price`)

**Normalization, the practical version** (not the formal 1NF/2NF/3NF
definitions — just the rule that matters here): **don't store the same fact
in two places.** For example: `sale_items` should store `product_id` and
look the product's *name* up through that relationship — it should **not**
also store a `product_name` column. If it did, and a product got renamed
later, every past sale's receipt would silently show the new name for an
old sale, which is wrong (a receipt should show what was true *at the time
of sale*).

The one deliberate exception to "don't duplicate": `sale_items` **does**
store `unit_price` even though `products` also has a `price`. That's not a
normalization mistake — it's necessary, because prices change over time and
a receipt must show what the customer *actually paid*, not today's price.

## Exercise

Write `database/schema.sql` containing `CREATE TABLE` statements for:

1. **`categories`**: `id` (auto-increment primary key), `name`
2. **`products`**: `id`, `name`, `price` (use `DECIMAL`, never `FLOAT`, for
   money — floats introduce rounding errors), `quantity`, `expiry_date`
   (nullable — `NULL` means "not perishable"), `category_id` (foreign key to
   `categories.id`, nullable)
3. **`sales`**: `id`, `created_at` (timestamp, defaulting to now), `total`
   (`DECIMAL`)
4. **`sale_items`**: `id`, `sale_id` (foreign key to `sales.id`),
   `product_id` (foreign key to `products.id`), `quantity`, `unit_price`
   (`DECIMAL` — the price *at the time of this sale*)

Use `InnoDB` as the storage engine (it supports foreign keys; MariaDB's
default) and `utf8mb4` as the character set.

Don't run this yet — Session 8 is where you'll actually create these tables
in your database and start querying them.

## Self-check

- [ ] Every table has a primary key
- [ ] Every foreign key points at a primary key of another table in your
      schema
- [ ] `price`, `total`, and `unit_price` all use `DECIMAL`, not `FLOAT` or
      `INT`
- [ ] `sale_items` does **not** have a `product_name` column
- [ ] `sale_items` **does** have its own `unit_price`, separate from
      `products.price`
- [ ] You can explain, in your own words, why storing `unit_price` on
      `sale_items` is *not* a normalization violation, while storing
      `product_name` there *would* be

Compare against `session-07-end`, then move on to [Session 8](session-08.md).
