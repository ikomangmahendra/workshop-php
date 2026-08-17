# Session 6 — Reference notes

Expected output of `php playground/session-06.php`:

```
USB Cable: $4.99 x 10 = $49.90
Couldn't create product: Price cannot be negative, got -5
Finished trying to construct the bad product.
Couldn't update quantity: Quantity cannot be negative, got -3
Finished trying to update quantity.
Cable quantity is still: 10
```

`playground/session-02.php` is gone, same reasoning as `session-01.php` in
Session 5 — its whole point was demonstrating clamping, which no longer
exists. Its working version stays on `session-02-end`.

**Phase 1 is done.** `Product`/`PerishableProduct`/`Sellable`/`Discountable`
now form a small but complete, correctly-encapsulated OOP hierarchy. Phase 2
starts putting this in MariaDB.
