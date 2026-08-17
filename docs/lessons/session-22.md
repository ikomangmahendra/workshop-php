# Session 22 — Authentication (optional/stretch)

## Goal

Add login/logout with properly hashed passwords. This is the first of three
optional stretch sessions - only continue here once the required core
scope (Sessions 0-21) is solid.

## Concepts

**Never store plain-text passwords.** PHP's `password_hash()` and
`password_verify()` handle this correctly without you needing to know the
underlying algorithm details:

```php
$hash = password_hash($plainTextPassword, PASSWORD_DEFAULT);
// store $hash in the database - never the plain password

$isCorrect = password_verify($enteredPassword, $hash); // true/false
```

`password_hash()` includes a random "salt" automatically and produces a
different-looking hash every time even for the same input - that's normal
and correct; `password_verify()` still matches it against the right
password.

**A `users` table** (add to `database/schema.sql`, and run this one
`CREATE TABLE` against your existing `pos_app` database):

```sql
CREATE TABLE users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) NOT NULL UNIQUE,
    password_hash VARCHAR(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;
```

**No public registration form** - this is an internal tool for
cashiers/admins, not a public website. Accounts get created by whoever runs
the app, via a small command-line script:

```php
// scripts/create-user.php
<?php
require __DIR__ . '/../vendor/autoload.php';

use App\Database\Connection;
use App\Repositories\UserRepository;

[$script, $username, $password] = $argv;

$users = new UserRepository(Connection::get());
$users->create($username, password_hash($password, PASSWORD_DEFAULT));

echo "User '{$username}' created." . PHP_EOL;
```

Run it from the command line: `php scripts/create-user.php admin secret123`
(`$argv` is how a CLI PHP script reads its command-line arguments - `$argv[0]`
is the script name itself, so listing `$script` first in the destructuring
above just discards it).

**Login flow**: look up the user by username, verify the password against
the stored hash, and if correct, store their id in the session:

```php
public function login(): void
{
    $user = $this->users->findByUsername($_POST['username'] ?? '');

    if ($user === null || !password_verify($_POST['password'] ?? '', $user['password_hash'])) {
        echo View::render('auth/login', ['error' => 'Invalid username or password.']);
        return;
    }

    $_SESSION['user_id'] = $user['id'];
    $_SESSION['username'] = $user['username'];

    header('Location: /products');
}
```

Note the login failure message is deliberately generic ("Invalid username or
password") rather than "wrong password" or "no such user" - never reveal
*which* part was wrong, or you've handed an attacker a way to discover valid
usernames.

## Exercise

1. Add the `users` table to `database/schema.sql` and run that one
   `CREATE TABLE` against your `pos_app` database.
2. Create `src/Repositories/UserRepository.php` with `findByUsername(string $username): ?array`
   and `create(string $username, string $passwordHash): int`.
3. Create `scripts/create-user.php` as shown above, and use it to create
   yourself an account.
4. Create `src/Controllers/AuthController.php` with `showLogin()` (`GET
   /login`), `login()` (`POST /login`), and `logout()` (`POST /logout` -
   just `unset($_SESSION['user_id'], $_SESSION['username']);` then
   redirect).
5. Create `resources/views/auth/login.php` - a simple username/password
   form, showing `$error` if present.
6. Update `layout.php`'s nav bar: show "Logged in as {username} | Logout"
   (a small logout form/button) if `$_SESSION['user_id']` is set, otherwise
   a "Login" link.
7. Register `GET /login`, `POST /login`, `POST /logout`.

## Self-check

- [ ] `php scripts/create-user.php <name> <password>` creates a user with a
      hashed (not plain-text) password - check the `users` table directly
- [ ] Logging in with the correct password redirects to `/products` and the
      nav bar now shows your username
- [ ] Logging in with a wrong password shows the generic error message
- [ ] Logging out returns the nav bar to showing "Login"

**Note**: nothing is actually *protected* yet - anyone can still create,
edit, or delete products, or check out, whether logged in or not. That's
Session 23.

Compare against `session-22-end`, then move on to [Session 23](session-23.md).
