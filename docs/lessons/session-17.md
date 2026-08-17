# Session 17 — Shopping Cart

## Goal

Let a visitor add products to a cart that persists across page loads (until
they close the browser or check out), using PHP sessions.

## Concepts

**PHP sessions**: `$_SESSION` is a superglobal array that persists between
requests *for the same visitor*, stored server-side and linked to their
browser via a cookie. You must call `session_start()` before touching
`$_SESSION` - once, at the very top of `public/index.php`, before routing.

**The cart itself** is just `[product_id => quantity]` - we don't need a
database table for it (it's temporary, tied to a browser session, not
permanent data). A small static helper class centralizes the logic, same
spirit as `Connection`:

```php
namespace App\Core;

class Cart
{
    public static function add(int $productId, int $quantity = 1): void
    {
        $_SESSION['cart'][$productId] = ($_SESSION['cart'][$productId] ?? 0) + $quantity;
    }

    public static function updateQuantity(int $productId, int $quantity): void
    {
        if ($quantity <= 0) {
            self::remove($productId);
            return;
        }

        $_SESSION['cart'][$productId] = $quantity;
    }

    public static function remove(int $productId): void
    {
        unset($_SESSION['cart'][$productId]);
    }

    public static function items(): array
    {
        return $_SESSION['cart'] ?? [];
    }

    public static function clear(): void
    {
        unset($_SESSION['cart']);
    }
}
```

**Building the cart page's data**: `Cart::items()` only has ids and
quantities - the controller looks up each product's current name/price via
`ProductRepository` and computes subtotals:

```php
public function index(): void
{
    $items = [];
    $total = 0.0;

    foreach (Cart::items() as $productId => $quantity) {
        $product = $this->products->find($productId);

        if ($product === null) {
            continue; // it was deleted from the catalog after being added to a cart
        }

        $subtotal = $product['price'] * $quantity;
        $total += $subtotal;
        $items[] = ['product' => $product, 'quantity' => $quantity, 'subtotal' => $subtotal];
    }

    echo View::render('cart/index', ['items' => $items, 'total' => $total]);
}
```

Note the `continue` - always guard against a product being deleted (Session
16!) after it was added to someone's cart. Prices/quantities are looked up
live from the database, not stored in the session, so the cart total is
always accurate even if a price changed.

## Exercise

1. Add `session_start();` as the very first line of `public/index.php`
   (before the static-file check, actually — it needs to run for every
   request, including ones that later turn out to be static files, so put
   it first).
2. Create `src/Core/Cart.php` as shown above.
3. Create `src/Controllers/CartController.php` with `index()`, `add()`
   (reads `product_id`/`quantity` from `$_POST`), `update()`, `remove()` -
   the last three should all redirect to `/cart` after acting.
4. Create `resources/views/cart/index.php`: a table of cart items (name,
   unit price, a small quantity-update form, subtotal, a remove button),
   and the total at the bottom. Show a "Your cart is empty" message if
   there are no items.
5. Add a small "Add to cart" form to `products/show.php` (product id as a
   hidden field, a quantity input defaulting to 1, posting to `/cart/add`).
6. Register routes: `GET /cart`, `POST /cart/add`, `POST /cart/update`,
   `POST /cart/remove`.
7. Add a "Cart" link to the nav bar.

## Self-check

- [ ] Adding the same product twice increases its quantity rather than
      creating a duplicate row
- [ ] The cart persists across page navigations (it's server-side session
      state, not lost on reload)
- [ ] Updating a quantity to `0` (or below) removes that item
- [ ] The total is the sum of every line's subtotal, recalculated from
      current product prices - not a stale stored value
- [ ] An empty cart shows a friendly message, not an empty table

Compare against `session-17-end`, then move on to [Session 18](session-18.md).
