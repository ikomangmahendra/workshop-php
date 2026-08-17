# Session 9 — PDO Basics

## Goal

Connect to MariaDB from PHP properly, and never write a query the unsafe way
again.

## Concepts

**Connecting** — you did this bare-bones in Session 0's
`test-db-connection.php`. Properly, you also want PDO to *throw exceptions*
on errors (by default it silently fails, which hides bugs):

```php
$pdo = new PDO(
    "mysql:host=127.0.0.1;dbname=pos_app;charset=utf8mb4",
    "root",
    "your-password",
    [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION]
);
```

**The SQL injection problem.** Never build a query by concatenating user
input into a string:

```php
// NEVER DO THIS:
$name = $_GET['name']; // imagine this is "'; DROP TABLE products; --"
$pdo->query("SELECT * FROM products WHERE name = '{$name}'");
```

If `$name` comes from a user and contains SQL syntax, it gets executed as
part of your query. This is one of the most common real-world web
vulnerabilities.

**Prepared statements** fix this completely — the query structure and the
data are sent to the database *separately*, so data can never be
interpreted as SQL:

```php
$stmt = $pdo->prepare("SELECT * FROM products WHERE name = ?");
$stmt->execute([$name]);
$rows = $stmt->fetchAll(PDO::FETCH_ASSOC);
```

The `?` is a **placeholder**. `execute([$name])` binds `$name` into that
placeholder as pure data, never as SQL syntax — no matter what characters it
contains. You can also use named placeholders (`:name`) with an associative
array in `execute()`, which reads more clearly once queries have several
parameters.

**Fetching**: `fetchAll(PDO::FETCH_ASSOC)` returns every row as an
associative array (`$row['name']`, `$row['price']`, ...). `fetch()` (no
"All") gets just the next row — useful in a loop, or when you expect exactly
one row.

**Inserting** works the same way:

```php
$stmt = $pdo->prepare("INSERT INTO categories (name) VALUES (?)");
$stmt->execute(['Household']);
echo $pdo->lastInsertId(); // the new row's auto-increment id
```

## Exercise

In `playground/session-09.php`:

1. Connect to `pos_app` with PDO, with `ERRMODE_EXCEPTION` enabled.
2. Prepare and execute a `SELECT` for all products in a given category name,
   using a **join** and a **placeholder** for the category name (try
   `'Snacks'`).
3. Loop over the results with `fetchAll(PDO::FETCH_ASSOC)` and print each
   product's name and price.
4. Prepare and execute an `INSERT` adding a new category (e.g.
   `'Household'`), then print `$pdo->lastInsertId()`.
5. As a comment in the file (not code you run), write the "never do this"
   concatenated version of the query from step 2, so you have both side by
   side for reference.

## Self-check

- [ ] Your script never builds a SQL string with `.` or `{$var}`
      interpolation of a variable that holds user-facing data — only `?`/`:name`
      placeholders
- [ ] The category join query returns the correct products for the category
      you tested
- [ ] The insert reports a real `lastInsertId()`, and `SELECT * FROM
      categories;` in HeidiSQL confirms the new row exists
- [ ] You can explain, in one or two sentences, *why* a prepared statement
      can't be SQL-injected, not just *that* it can't be

Compare against `session-09-end`, then move on to [Session 10](session-10.md).
