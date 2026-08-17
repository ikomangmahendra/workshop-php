# Session 11 — Front Controller & Simple Router

## Goal

Turn `public/index.php` from a static page into the single entry point for
the whole app, with a small `Router` class deciding what runs for each URL.
This closes out the "boring plumbing" and sets up Phase 4's actual features.

## Concepts

**Front controller**: instead of a separate PHP file per page
(`products.php`, `cart.php`, `checkout.php`, ...), *every* request goes
through one file (`public/index.php`), which decides what to do based on the
URL. This is how virtually every modern PHP app (framework or not) works.

**How we'll run it locally**: PHP's built-in dev server can take a "router
script" — every request runs through it first:

```bash
php -S localhost:8000 -t public public/index.php
```

`-t public` sets `public/` as the document root; `public/index.php` runs for
every request that isn't an existing static file. (In a real deployed app,
Apache/Nginx rewrite rules do this job instead — out of scope for this
course, since we're staying local-only.)

**A simple router** maps a `(method, path)` pair to a handler function:

```php
namespace App\Core;

class Router
{
    private array $routes = [];

    public function get(string $path, callable $handler): void
    {
        $this->routes['GET'][$path] = $handler;
    }

    public function post(string $path, callable $handler): void
    {
        $this->routes['POST'][$path] = $handler;
    }

    public function dispatch(string $method, string $path): void
    {
        $handler = $this->routes[$method][$path] ?? null;

        if ($handler === null) {
            http_response_code(404);
            echo "404 Not Found";
            return;
        }

        $handler();
    }
}
```

This only does **exact path matching** (`/products`, not `/products/{id}`) —
that's a deliberate simplification. Where a page needs a parameter (like
"which product"), we'll use a query string instead: `/product?id=5`, read
via `$_GET['id']`. Simpler than pattern-matching routes, and completely fine
for an app this size.

`public/index.php` becomes:

```php
<?php
require __DIR__ . '/../vendor/autoload.php';

use App\Core\Router;

$router = new Router();

$router->get('/', function () {
    echo "Welcome to the POS app!";
});

$path = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);
$router->dispatch($_SERVER['REQUEST_METHOD'], $path);
```

`parse_url(..., PHP_URL_PATH)` strips off any `?query=string` so route
matching only looks at the path part of the URL.

## Exercise

1. Create `src/Core/Router.php` as shown above.
2. Replace `public/index.php`'s content with the front-controller version
   above, registering at least two routes: `/` (a welcome message) and
   `/about` (a short description of the app).
3. Start the server: `php -S localhost:8000 -t public public/index.php`
4. Visit `http://localhost:8000/` and `http://localhost:8000/about` in your
   browser — confirm each shows the right message.
5. Visit a route you didn't register (e.g. `http://localhost:8000/nope`) —
   confirm you get "404 Not Found".

## Self-check

- [ ] `public/index.php` contains no page-specific logic itself — it only
      sets up routes and dispatches
- [ ] `/` and `/about` each show distinct, correct content
- [ ] An unregistered path returns "404 Not Found"
- [ ] You can explain what "front controller" means in your own words

Compare against `session-11-end`, then move on to [Session 12](session-12.md).
