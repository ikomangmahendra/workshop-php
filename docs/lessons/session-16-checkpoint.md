# Session 16 — Reference notes

Verified full CRUD cycle end-to-end against real MariaDB:

- `POST /products/create` with valid data → 302 redirect to `/products`,
  new product appears in the list
- Empty `name` → re-shows the form with "Name is required."
- Negative `price` → re-shows the form with "Price cannot be negative, got
  -5" (straight from `InvalidPriceException`, Session 6)
- `GET /product/edit?id={id}` pre-fills every field correctly
- `POST /product/edit` with updated values → row is updated in place (same
  id), not duplicated
- `POST /product/delete` → row removed, subsequent `GET /product?id={id}`
  correctly 404s

Remember: only one validation error shows at a time (whichever `Product`'s
constructor hits first). That's expected for now - Session 21 revisits
validation UX across the whole app.
