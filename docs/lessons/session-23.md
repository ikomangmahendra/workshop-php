# Session 23 — Roles (optional/stretch)

## Goal

Distinguish **cashier** (browse products, run checkout) from **admin**
(also manages the catalog: create/edit/delete products), and actually
enforce it - Session 22 added login, but nothing was protected yet.

## Concepts

**Add a role to `users`** - a real schema change against a table that
already has data in it (an `ALTER TABLE`, not a fresh `CREATE TABLE`):

```sql
ALTER TABLE users ADD COLUMN role ENUM('cashier', 'admin') NOT NULL DEFAULT 'cashier';
```

**Store the role at login**, alongside the user id (Session 22 already
does this for `user_id`/`username` - just add one more line):

```php
$_SESSION['role'] = $user['role'];
```

**A small `Auth` helper** centralizes "who's logged in, what can they do":

```php
namespace App\Core;

class Auth
{
    public static function check(): bool
    {
        return isset($_SESSION['user_id']);
    }

    public static function role(): ?string
    {
        return $_SESSION['role'] ?? null;
    }

    public static function requireRole(string $role): bool
    {
        if (self::role() !== $role) {
            http_response_code(403);
            echo View::render('auth/forbidden');
            return false;
        }

        return true;
    }
}
```

**Guarding a controller action** follows the same shape as the
not-found/validation guards you've already written - check first, bail out
early if it fails:

```php
public function createForm(): void
{
    if (!Auth::requireRole('admin')) {
        return;
    }

    // ... existing logic ...
}
```

## Exercise

1. Run the `ALTER TABLE` above against your `pos_app` database.
2. Update `scripts/create-user.php` to accept an optional third argument
   for role (default `'cashier'` if omitted), and `UserRepository::create()`
   to accept and store it.
3. Update `AuthController::login()` to also set `$_SESSION['role']`.
4. Create `src/Core/Auth.php` as shown above, and
   `resources/views/auth/forbidden.php` (a simple "You don't have
   permission to do that." message).
5. Add `if (!Auth::requireRole('admin')) { return; }` as the first line of
   `ProductController::createForm()`, `store()`, `editForm()`, `update()`,
   and `destroy()`. Leave `index()` and `show()` open to everyone (cashiers
   need to browse products to ring up sales).
6. Create an admin account and a cashier account with
   `scripts/create-user.php` to test both roles.

## Self-check

- [ ] Logging in as a **cashier** and visiting `/products/create` shows
      "You don't have permission to do that." (403), not the form
- [ ] Logging in as an **admin** can still create/edit/delete products
      normally
- [ ] Both roles can browse `/products`, add to cart, and complete checkout
- [ ] A logged-out visitor hitting `/products/create` also gets 403 (not
      logged in at all still fails the `role() !== 'admin'` check, since
      `role()` returns `null`)

Compare against `session-23-end`, then move on to [Session 24](session-24.md)
(optional).
