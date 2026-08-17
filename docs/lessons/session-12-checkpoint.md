# Session 12 — Reference notes

Verified via `curl` against the built-in server:

- `GET /` → `<h1>Welcome to the POS app!</h1>`
- `GET /about` → `<p>A simple point-of-sale app built with native PHP, MariaDB, and Tailwind CSS.</p>`
- `GET /nope` → still 404, unchanged

`public/index.php` is now purely wiring: create the router, register two
routes pointing at `HomeController` methods, dispatch. Every future page
(products, cart, checkout, receipt...) follows this same three-step pattern:
a route in `index.php`, a controller method, a view template.
