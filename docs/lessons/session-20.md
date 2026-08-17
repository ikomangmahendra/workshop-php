# Session 20 — Receipt

## Goal

Turn the bare "Sale #3 confirmed" confirmation page into a real, printable
receipt. This is the last session of the **required core scope** - after
this, the POS app does everything Session 5's syllabus originally promised.

## Concepts

**Fetching a completed sale**: `sale_items` already has everything a
receipt needs, joined with `products` for the name (remember Session 7:
`sale_items.unit_price` is the price *at the time of sale*, not today's
`products.price`):

```php
public function find(int $id): ?array
{
    $stmt = $this->pdo->prepare("SELECT * FROM sales WHERE id = ?");
    $stmt->execute([$id]);
    $row = $stmt->fetch(PDO::FETCH_ASSOC);

    return $row !== false ? $row : null;
}

public function items(int $saleId): array
{
    $stmt = $this->pdo->prepare(
        "SELECT sale_items.*, products.name AS product_name
         FROM sale_items
         JOIN products ON sale_items.product_id = products.id
         WHERE sale_items.sale_id = ?"
    );
    $stmt->execute([$saleId]);

    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}
```

**Printing without JavaScript**: browsers already have native printing
(<kbd>Ctrl</kbd>/<kbd>Cmd</kbd>+<kbd>P</kbd>). Tailwind's `print:` variant
lets you hide the nav bar and footer *only* when printing, with no
JavaScript at all:

```html
<nav class="... print:hidden">
```

The receipt content itself renders normally in the browser and cleanly on
paper - one set of markup, two presentations, done entirely in CSS.

## Exercise

1. Add `SaleRepository::find(int $id): ?array` and `items(int $saleId): array`
   as shown above.
2. Update `CheckoutController::complete()` to fetch the sale and its items
   (404 via `checkout/not-found` if the sale id doesn't exist), and render
   a new `checkout/receipt` view instead of the old bare confirmation.
3. Build `resources/views/checkout/receipt.php`: sale id, date
   (`$sale['created_at']`), a table of items (product name, quantity, unit
   price, subtotal per line), and the total - laid out so it reads sensibly
   as a printed receipt (narrower content, clear line items).
4. Add `print:hidden` to the `<nav>` and `<footer>` in `layout.php`.
5. Complete a real checkout, then try browser print preview
   (<kbd>Ctrl</kbd>/<kbd>Cmd</kbd>+<kbd>P</kbd>) on the receipt page -
   confirm the nav/footer disappear and only the receipt shows.

## Self-check

- [ ] `/checkout/complete?sale_id={a real id}` shows the correct products,
      quantities, unit prices, and total for that specific sale
- [ ] `/checkout/complete?sale_id=99999` (nonexistent) shows a 404, not a
      PHP error
- [ ] Print preview hides the nav bar and footer, showing only the receipt
- [ ] The receipt's unit prices match what was actually charged at the time
      of that sale, not necessarily today's catalog prices

**Phase 4 complete — the required core scope is done.** Catalog, cart,
checkout, inventory, and receipt all work together. Session 21 is a polish
pass across everything built so far; Sessions 22-24 are optional stretch
features.

Compare against `session-20-end`, then move on to [Session 21](session-21.md).
