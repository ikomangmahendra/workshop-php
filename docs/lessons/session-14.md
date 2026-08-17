# Session 14 — Layout & Navigation Shell

## Goal

Stop repeating `<!doctype html>`, `<head>`, and the Tailwind `<link>` tag in
every single view. Introduce one shared layout with a nav bar, and make
every page render *inside* it.

## Concepts

**The problem so far**: `home/index.php` and `home/about.php` each contain a
full, separately-written HTML document. Every new page (products, cart,
checkout, receipt...) would otherwise repeat the same boilerplate, and
changing the nav bar would mean editing every single view file.

**The fix**: render the page's own content *first*, capture it as a string,
then render a shared layout that includes that string in the right place:

```php
namespace App\Core;

class View
{
    public static function render(string $template, array $data = []): string
    {
        extract($data);
        ob_start();
        require __DIR__ . '/../../resources/views/' . $template . '.php';
        $content = ob_get_clean();

        extract($data);
        $content = $content; // make it available to the layout below
        ob_start();
        require __DIR__ . '/../../resources/views/layout.php';

        return ob_get_clean();
    }
}
```

Now `resources/views/layout.php` holds the *only* copy of `<!doctype html>`,
`<head>`, the Tailwind stylesheet link, a nav bar, and a footer - and echoes
`$content` wherever the page-specific part should go:

```php
<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <title>POS App</title>
    <link rel="stylesheet" href="<?= \App\Core\Vite::asset('resources/css/app.css') ?>">
</head>
<body class="bg-gray-50 text-gray-900">
    <nav class="bg-blue-600 text-white px-6 py-4 flex gap-6">
        <a href="/" class="font-bold">POS App</a>
        <a href="/about" class="hover:underline">About</a>
    </nav>

    <main class="p-6">
        <?= $content ?>
    </main>

    <footer class="text-center text-sm text-gray-500 py-4">
        &copy; <?= date('Y') ?> POS App
    </footer>
</body>
</html>
```

Individual views become plain fragments again - no `<html>`/`<head>` of
their own:

```php
<!-- resources/views/home/index.php -->
<h1 class="text-3xl font-bold text-blue-600">Welcome to the POS app!</h1>
```

## Exercise

1. Create `resources/views/layout.php` as shown above.
2. Update `View::render()` to render the page content first, then wrap it in
   the layout, as shown above.
3. Strip `home/index.php` and `home/about.php` back down to just their
   inner content (no `<html>`/`<head>`/`<body>`).
4. Rebuild (`npm run build` if you changed any Tailwind classes) and confirm
   both pages now show the nav bar and footer, with the page-specific
   content in between.

## Self-check

- [ ] There is exactly **one** place in the codebase with `<!doctype html>`
- [ ] The nav bar and footer appear identically on both `/` and `/about`
- [ ] `home/index.php` and `home/about.php` contain only their own content,
      nothing shared
- [ ] Adding a new nav link only requires editing `layout.php`, not every
      view

Compare against `session-14-end`, then move on to [Session 15](session-15.md).
