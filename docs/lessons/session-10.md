# Session 10 — A Database/Repository Class

## Goal

Stop writing raw SQL directly in scripts. Wrap it behind small OOP classes —
this is the pattern the rest of the app (from Session 15 onward) will use.

## Concepts

**The problem so far**: every playground script repeats the same connection
setup, and mixes "how to talk to the database" with "what the script is
trying to do." That doesn't scale once there are a dozen screens all needing
products.

**A `Connection` class** centralizes connection setup in one place:

```php
namespace App\Database;

use PDO;

class Connection
{
    private static ?PDO $instance = null;

    public static function get(): PDO
    {
        if (self::$instance === null) {
            self::$instance = new PDO(
                "mysql:host=127.0.0.1;dbname=pos_app;charset=utf8mb4",
                "root",
                "",
                [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION]
            );
        }

        return self::$instance;
    }
}
```

`static` here means `$instance` and `get()` belong to the *class itself*,
not to any particular object — you call `Connection::get()`, you never `new
Connection()`. The `if ($instance === null)` check means the actual PDO
connection is only created once, the first time it's needed, then reused.

**A Repository class** wraps all the SQL for one entity behind plain PHP
method names:

```php
namespace App\Repositories;

use PDO;

class ProductRepository
{
    public function __construct(private PDO $pdo) {}

    public function all(): array
    {
        return $this->pdo->query("SELECT * FROM products")->fetchAll(PDO::FETCH_ASSOC);
    }

    public function create(string $name, float $price, int $quantity): int
    {
        $stmt = $this->pdo->prepare(
            "INSERT INTO products (name, price, quantity) VALUES (?, ?, ?)"
        );
        $stmt->execute([$name, $price, $quantity]);

        return (int) $this->pdo->lastInsertId();
    }
}
```

Calling code never writes SQL directly anymore — it just calls
`$repo->all()` or `$repo->create(...)`. This is the **Repository pattern**:
each entity (products, sales, ...) gets its own repository class that's the
*only* place SQL for that entity lives. Notice the PDO connection is
**injected** through the constructor rather than the repository creating it
itself — that's what makes this class easy to test and reuse.

## Exercise

1. Create `src/Database/Connection.php` as shown above.
2. Create `src/Repositories/ProductRepository.php` with:
   - `all(): array` — every product
   - `findByCategory(string $categoryName): array` — products in a given
     category (reuse the join from Session 9)
   - `create(string $name, float $price, int $quantity, ?string $expiryDate, ?int $categoryId): int`
     — returns the new product's id
   - `updateQuantity(int $id, int $quantity): void`
   - `delete(int $id): void`
3. In `playground/session-10.php`, use `Connection::get()` and
   `ProductRepository` to: list all products, create a new one, update its
   quantity, then delete it — printing the product list before and after
   each step so you can see the effect.

## Self-check

- [ ] No `playground/session-10.php` code calls `$pdo->prepare()` or
      `$pdo->query()` directly — only `ProductRepository` methods
- [ ] `Connection::get()` returns the *same* PDO instance every time it's
      called (you can verify with `var_dump(Connection::get() === Connection::get());` → `true`)
- [ ] Creating, updating, and deleting a product via the repository are all
      reflected correctly when you re-list products afterward
- [ ] You can explain what would go wrong if `ProductRepository`'s
      constructor created its own `new PDO(...)` instead of receiving one

**Phase 2 complete.** Data now lives in MariaDB, reachable through clean OOP
repositories. Phase 3 builds the actual web app skeleton on top of this.

Compare against `session-10-end`, then move on to [Session 11](session-11.md).
