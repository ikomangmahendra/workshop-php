# Session 18 — Reference notes

Verified end-to-end against real MariaDB: cart with Soda Can (qty 3, $2.00)
+ Notebook (qty 2, $3.00) → checkout total **$12.00** → confirming purchase
produced:

```
sales:      id=1, total=12.00
sale_items: sale_id=1, product_id=2, quantity=3, unit_price=2.00
            sale_id=1, product_id=7, quantity=2, unit_price=3.00
```

- Cart was empty again immediately after confirming
- Re-submitting `/checkout` afterward redirected to `/cart` instead of
  creating a duplicate sale (since the cart was already empty)
- `CartController` and `CheckoutController` now share `Cart::summary()` -
  no duplicated "build items + total" logic between them

Inventory (`products.quantity`) is untouched by this session on purpose -
that's Session 19.
