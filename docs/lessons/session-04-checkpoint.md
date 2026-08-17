# Session 4 — Reference notes

Expected output of `php playground/session-04.php`:

```
USB Cable | in stock: yes | price: $4.99 | 20% off: $3.99
Milk | in stock: yes | price: $2.49 | 20% off: $1.79
```

Milk's 20%-off price is *lower* than a flat 20% would give ($1.99) because
`PerishableProduct::applyDiscount()` stacks an extra 10% on top:
`4.99 * 0.80 = 3.992`, `2.49 * 0.80 * 0.90 = 1.7928` → rounds to `$1.79`.

`new Sellable()` fails with:
`Error: Cannot instantiate abstract class Sellable`
