# Session 3 — Reference notes

Expected output of `php playground/session-03.php`:

```
USB Cable: $4.99 x 10 = $49.90
Milk: $2.49 x 20 = $49.80 (expires 2026-09-01)
Bread: $3.29 x 15 = $49.35 (expires 2026-08-25)
```

Note the loop never checks `instanceof` — each object's own `describe()`
runs. That's polymorphism doing its job.
