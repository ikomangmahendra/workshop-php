# Session 15 — Reference notes

Verified against the Session 8 seed data (8 products across 3 categories):

- `/products` lists all 8 products, alphabetically, each with the correct
  category name and a working `/product?id={id}` link
- `/product?id=1` shows Bottled Water's full detail (Drinks, $1.50, qty 40,
  "Not perishable" since its `expiry_date` is `NULL`)
- `/product?id=99999` returns HTTP 404 with "Product not found" — no PHP
  warnings or errors, even though that id doesn't exist

This is the template every remaining Phase 4 feature follows: a repository
method, a controller action, a view, a route.
