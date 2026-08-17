# Session 18 — Checkout

## Goal

Turn a cart into a permanent `sales` + `sale_items` record in the database -
the moment a "shopping cart" becomes an actual completed transaction.

## Concepts

**First, a small refactor.** `CartController::index()` already computes
"cart items with product details + subtotals + total" - the checkout page
needs to compute *exactly the same thing*. Rather than duplicate that logic,
pull it into `Cart` itself:

```php
namespace App\Core;

use App\Repositories\ProductRepository;

class Cart
{
    // ... existing methods unchanged ...

    public static function summary(ProductRepository $products): array
    {
        $items = [];
        $total = 0.0;

        foreach (self::items() as $productId => $quantity) {
            $product = $products->find($productId);

            if ($product === null) {
                continue;
            }

            $subtotal = $product['price'] * $quantity;
            $total += $subtotal;
            $items[] = ['product' => $product, 'quantity' => $quantity, 'subtotal' => $subtotal];
        }

        return ['items' => $items, 'total' => $total];
    }
}
```

`CartController::index()` becomes just `echo View::render('cart/index',
Cart::summary($this->products));`. Both the cart page and the checkout page
now share one source of truth for "what's in the cart, and what does it
cost."

**Creating the sale**: a `SaleRepository` handles both inserts -
`sales` (one row) and `sale_items` (one row per distinct product):

```php
namespace App\Repositories;

use PDO;

class SaleRepository
{
    public function __construct(private PDO $pdo) {}

    public function create(float $total): int
    {
        $stmt = $this->pdo->prepare("INSERT INTO sales (total) VALUES (?)");
        $stmt->execute([$total]);

        return (int) $this->pdo->lastInsertId();
    }

    public function addItem(int $saleId, int $productId, int $quantity, float $unitPrice): void
    {
        $stmt = $this->pdo->prepare(
            "INSERT INTO sale_items (sale_id, product_id, quantity, unit_price) VALUES (?, ?, ?, ?)"
        );
        $stmt->execute([$saleId, $productId, $quantity, $unitPrice]);
    }
}
```

Notice `addItem` stores `unitPrice` from the cart summary (today's product
price) - exactly the Session 7 design decision about *why* `sale_items` has
its own `unit_price` column, not a lookup into `products`.

**The checkout flow**:

1. `GET /checkout` - show a read-only summary of the cart, with a "Confirm
   Purchase" button
2. `POST /checkout` - re-fetch the cart summary (never trust anything from
   the previous page load - recompute from the live cart + live prices),
   create the sale + its items, **clear the cart**, redirect somewhere that
   confirms it happened
3. A simple confirmation page for now - Session 20 turns this into a real
   printable receipt

## Exercise

1. Add `Cart::summary()` as shown above, and update `CartController::index()`
   to use it instead of its own duplicate loop.
2. Create `src/Repositories/SaleRepository.php` as shown above.
3. Create `src/Controllers/CheckoutController.php` with:
   - `show()` — redirect to `/cart` if the cart is empty, otherwise render
     `checkout/show` with the same summary shape as the cart page
   - `process()` — redirect to `/cart` if empty; otherwise recompute the
     summary, create the sale, add every item, call `Cart::clear()`, then
     redirect to `/checkout/complete?sale_id={id}`
   - `complete()` — read `sale_id` from `$_GET`, render `checkout/complete`
4. Create `resources/views/checkout/show.php` (cart summary + a `POST` form
   to `/checkout` with a "Confirm Purchase" button) and
   `resources/views/checkout/complete.php` (something like "Thank you!
   Sale #{id} confirmed.").
5. Register `GET /checkout`, `POST /checkout`, `GET /checkout/complete`.

## Self-check

- [ ] Confirming a purchase inserts exactly one `sales` row and one
      `sale_items` row per distinct product in the cart
- [ ] `sale_items.unit_price` matches what the cart showed at checkout time,
      not necessarily today's live `products.price` if you change it later
- [ ] After confirming, the cart is empty and `/cart` shows "Your cart is
      empty" again
- [ ] Visiting `/checkout` (or submitting it) with an empty cart redirects
      to `/cart` instead of erroring

Compare against `session-18-end`, then move on to [Session 19](session-19.md).
