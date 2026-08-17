# Session 19 — Inventory Decrement

## Goal

Make a completed sale actually reduce stock, guard against overselling, and
flag low-stock products in the catalog.

## Concepts

**Decrementing atomically**: don't read the quantity, subtract in PHP, then
write it back - do the subtraction *in the SQL itself*, so there's no gap
between reading and writing where the number could already be stale:

```php
public function decrementQuantity(int $id, int $amount): void
{
    $stmt = $this->pdo->prepare("UPDATE products SET quantity = quantity - ? WHERE id = ?");
    $stmt->execute([$amount, $id]);
}
```

`quantity = quantity - ?` means MariaDB computes the new value from
whatever the current row's value *actually is* at the moment the query
runs, not from a value your PHP code read earlier and might now be out of
date.

**Guarding against overselling**: before finalizing a sale, check every
cart line against the product's current stock. If checkout took a while (or
someone else already bought the last one), refuse the sale instead of
letting quantity go negative:

```php
foreach ($summary['items'] as $item) {
    if ($item['quantity'] > $item['product']['quantity']) {
        echo View::render('checkout/show', $summary + [
            'error' => "Not enough stock for {$item['product']['name']} (only {$item['product']['quantity']} left).",
        ]);
        return;
    }
}
```

This check happens *before* creating the sale - if anything fails, nothing
gets written to the database at all (no half-completed sale).

**Low-stock flag**: a simple visual cue in the catalog, reusing the
`quantity < 5` threshold from Session 8's practice query:

```php
<?php if ($product['quantity'] < 5): ?>
    <span class="text-red-600 font-semibold">Low stock (<?= (int) $product['quantity'] ?>)</span>
<?php else: ?>
    <?= (int) $product['quantity'] ?>
<?php endif; ?>
```

## Exercise

1. Add `ProductRepository::decrementQuantity(int $id, int $amount): void` as
   shown above.
2. In `CheckoutController::process()`, add the stock-check loop **before**
   creating the sale - if any item fails, render `checkout/show` again with
   an `error` message and stop.
3. After successfully adding each `sale_item`, call
   `$this->products->decrementQuantity(...)` for that product.
4. Update `resources/views/checkout/show.php` to display `$error` (if set)
   in a red banner above the table.
5. Update `resources/views/products/index.php`'s quantity column to show
   the low-stock flag for any product with `quantity < 5`.

## Self-check

- [ ] After a successful checkout, each purchased product's `quantity` in
      the database has actually decreased by the purchased amount
- [ ] Trying to buy more of a product than is in stock shows the error
      message and does **not** create a sale or change any quantity
- [ ] `/products` visually flags any product with fewer than 5 in stock
- [ ] You can explain why `quantity = quantity - ?` is safer than reading
      the quantity in PHP first and writing back `quantity - $amount`

**Phase 4's required scope is nearly done** - one more session (the
receipt) and the core POS app is functionally complete.

Compare against `session-19-end`, then move on to [Session 20](session-20.md).
