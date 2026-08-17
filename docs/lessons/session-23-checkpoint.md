# Session 23 — Reference notes

Verified against real MariaDB with an `admin` and a `cashier1` account:

- Logged out entirely: `/products/create` → **403**
- Logged in as `cashier1` (role `cashier`): `/products/create` → **403**,
  showing "You don't have permission to do that." - but `/products` (200)
  and `/cart/add` (302, succeeds) both still work fine
- Logged in as `admin` (role `admin`): `/products/create` → **200**, form
  loads normally

`scripts/create-user.php <username> <password> [role]` defaults to
`cashier` when the role argument is omitted.

Two of three optional stretch sessions are done. Session 24 (reports
dashboard) is the last one - the app is already fully usable without it.
