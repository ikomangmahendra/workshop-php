# Session 22 — Reference notes

Verified end-to-end against real MariaDB:

- `php scripts/create-user.php admin secret123` created a user whose stored
  `password_hash` starts with `$2y$` (bcrypt) - never the plain password
- Logging in with `wrong` as the password showed the generic "Invalid
  username or password." message
- Logging in with the correct password redirected to `/products`, and the
  nav bar switched from "Login" to "Logged in as admin"
- Logging out switched the nav bar back to "Login"

Reminder: nothing is access-controlled yet - `/products/create`,
`/product/edit`, `/product/delete`, and checkout all still work whether
you're logged in or not. Session 23 adds actual access control.
