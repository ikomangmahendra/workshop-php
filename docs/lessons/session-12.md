# Session 12 — MVC-lite Structure

## Goal

Stop writing HTML inline inside closures in `index.php`. Separate the app
into **Models**, **Views**, and **Controllers** — a structure you'll reuse
for every feature from Session 14 onward.

## Concepts

**MVC**, in this app's flavor:

- **Model** — your data and business rules: `Product`, `ProductRepository`,
  etc. (already built, Phase 1/2)
- **View** — plain PHP templates that only handle *displaying* data, no
  business logic
- **Controller** — receives the request, asks a Model/Repository for data,
  picks a View to render

**Views** live outside `src/` (they're templates, not classes — Composer's
autoloader has no reason to know about them) in `resources/views/`. A small
`View` helper renders one and returns it as a string:

```php
namespace App\Core;

class View
{
    public static function render(string $template, array $data = []): string
    {
        extract($data);
        ob_start();
        require __DIR__ . '/../../resources/views/' . $template . '.php';

        return ob_get_clean();
    }
}
```

`extract($data)` turns an array like `['name' => 'Milk']` into a real
variable `$name` inside the included template. `ob_start()`/`ob_get_clean()`
capture whatever the template echoes/prints into a string instead of sending
it straight to the browser — so the controller decides when output actually
happens.

**Controllers** live in `src/Controllers/`, one class per group of related
pages:

```php
namespace App\Controllers;

use App\Core\View;

class HomeController
{
    public function index(): void
    {
        echo View::render('home/index');
    }

    public function about(): void
    {
        echo View::render('home/about');
    }
}
```

**Wiring it up** — a route can point at `[$controller, 'method']` instead of
a closure; PHP can call an array like that directly as `$handler()`:

```php
$homeController = new HomeController();
$router->get('/', [$homeController, 'index']);
$router->get('/about', [$homeController, 'about']);
```

## Exercise

1. Create `resources/views/home/index.php` and `resources/views/home/about.php`
   — move the welcome/about HTML out of `index.php`'s closures and into
   these two template files.
2. Create `src/Core/View.php` as shown above.
3. Create `src/Controllers/HomeController.php` with `index()` and `about()`
   methods that each `echo View::render(...)`.
4. Update `public/index.php` to register routes pointing at
   `[$homeController, 'index']` / `[$homeController, 'about']` instead of
   closures.
5. Restart the server and confirm `/` and `/about` still render exactly the
   same content as before.

## Self-check

- [ ] `public/index.php` contains zero HTML and zero business logic — only
      route registration and dispatch
- [ ] `HomeController` contains zero HTML — only "get data, render a view"
- [ ] `resources/views/home/*.php` contain zero PHP logic beyond simple
      output of passed-in data
- [ ] `/` and `/about` render identically to Session 11

**Phase 3 continues** — one more session (Tailwind + Vite) before Phase 4
starts building real features on top of this structure.

Compare against `session-12-end`, then move on to [Session 13](session-13.md).
