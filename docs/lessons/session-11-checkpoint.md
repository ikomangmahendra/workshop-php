# Session 11 — Reference notes

Verified with `php -S localhost:8000 -t public public/index.php`:

- `GET /` → `Welcome to the POS app!`
- `GET /about` → `A simple point-of-sale app built with native PHP, MariaDB, and Tailwind CSS.`
- `GET /nope` → HTTP 404, body `404 Not Found`

From here on, every new page in the app is a new route registered in
`public/index.php`, dispatching to a handler - no new top-level PHP files in
`public/`.
