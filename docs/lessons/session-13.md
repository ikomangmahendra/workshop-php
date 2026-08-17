# Session 13 — Tailwind v4 + Vite Setup

## Goal

Get real, compiled Tailwind CSS into the app - the last piece of Phase 3
before Phase 4 starts building actual POS screens.

## Concepts

**Why a build step at all?** Tailwind works by scanning your project files
for class names (`text-blue-600`, `flex`, `p-4`, ...) and generating *only*
the CSS those classes need - not the entire framework. That scanning +
generation is what Vite runs for us.

**Tailwind v4 is CSS-first** - unlike older Tailwind, there's no
`tailwind.config.js` to write for this course. You write one line of CSS:

```css
/* resources/css/app.css */
@import "tailwindcss";
```

and Tailwind automatically scans your project for class names (respecting
`.gitignore`, so `node_modules`/`vendor` are skipped) - no `content: [...]`
array to maintain.

**`vite.config.js`** wires the `@tailwindcss/vite` plugin in and tells Vite
where things live:

```js
import { defineConfig } from 'vite'
import tailwindcss from '@tailwindcss/vite'

export default defineConfig({
  plugins: [tailwindcss()],
  publicDir: false, // public/ is PHP's docroot, not Vite's static-asset folder
  build: {
    outDir: 'public/build',
    manifest: true,
    rollupOptions: {
      input: 'resources/css/app.css',
    },
  },
})
```

`manifest: true` makes Vite write `public/build/.vite/manifest.json`, a
lookup table from source file → actual built filename (which includes a
content hash, e.g. `app-B2VE6WIS.css`, so browsers don't cache a stale
version after you change something).

**Reading the manifest from PHP** - a small helper resolves the current
hashed filename so your views never hardcode it:

```php
namespace App\Core;

class Vite
{
    private static ?array $manifest = null;

    public static function asset(string $entry): string
    {
        if (self::$manifest === null) {
            $path = __DIR__ . '/../../public/build/.vite/manifest.json';
            self::$manifest = json_decode(file_get_contents($path), true);
        }

        $file = self::$manifest[$entry]['file'] ?? null;

        if ($file === null) {
            throw new \RuntimeException("Asset \"{$entry}\" not found. Did you run npm run build?");
        }

        return '/build/' . $file;
    }
}
```

**Two npm scripts** — a one-off production-style build, and a watch mode
that rebuilds automatically while you work:

```json
"scripts": {
    "dev": "vite build --watch",
    "build": "vite build"
}
```

We're not running Vite's dev server (with hot-reload) — that needs a proxy
setup between it and PHP that's more moving parts than this course needs.
`npm run dev` (watch mode) rebuilds the CSS file on every save; you just
refresh the browser tab yourself.

**One more thing the router needs**: once there's a real file under
`public/build/`, the built-in PHP server needs to serve *that* directly
instead of routing it through your `Router` (which would 404 it — it has no
route registered for `/build/assets/app-XYZ.css`). The fix goes at the very
top of `public/index.php`, before anything else runs:

```php
$requestedFile = __DIR__ . parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);
if ($_SERVER['REQUEST_URI'] !== '/' && is_file($requestedFile)) {
    return false; // let the built-in server serve this file as-is
}
```

Returning `false` from a router script is PHP's built-in server's signal to
fall back to serving the requested file normally, if it exists. Without
this check, every static asset your app ever serves (CSS now, maybe images
later) would 404.

## Exercise

1. Run `npm install vite @tailwindcss/vite tailwindcss --save-dev` and create
   `package.json` (with the two scripts above), `vite.config.js`, and
   `resources/css/app.css` as shown.
2. Create `src/Core/Vite.php` as shown above.
3. In `resources/views/home/index.php` and `about.php`, wrap the content in
   a full HTML document (`<!doctype html>`, `<head>` with a `<link>` tag
   pointing at `App\Core\Vite::asset('resources/css/app.css')`, `<body>`),
   and add a couple of Tailwind utility classes to the heading (e.g.
   `class="text-3xl font-bold text-blue-600"`) so you can visually confirm
   styles are actually applying, not just that the page loads.
4. Add the static-file passthrough check shown above to the very top of
   `public/index.php`.
5. Run `npm run build`, then start the PHP server and check both pages in
   your browser - the heading should render styled, not as plain black text.
6. Change the Tailwind classes on the heading (try a different color), run
   `npm run build` again, refresh, and confirm the change took effect.

## Self-check

- [ ] `public/build/.vite/manifest.json` exists after `npm run build`
- [ ] `/` and `/about` show visibly styled content (not unstyled black text)
      when viewed in a browser
- [ ] Changing a Tailwind class and rebuilding changes what you see, without
      editing the manifest or filenames by hand
- [ ] You can explain why `App\Core\Vite::asset()` returns a *different*
      filename after each rebuild

**Phase 3 complete.** Router, MVC structure, and a working Tailwind/Vite
pipeline are all in place. Phase 4 (Sessions 14-20) builds the actual POS
screens on top of this foundation.

Compare against `session-13-end`, then move on to [Session 14](session-14.md).
