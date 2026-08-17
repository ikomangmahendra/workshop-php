# Session 13 — Reference notes

Verified end-to-end with `npm run build` + `php -S localhost:8000 -t public public/index.php`:

- `public/build/.vite/manifest.json` maps `resources/css/app.css` →
  `assets/app-<hash>.css`
- `GET /` returns a full HTML document with
  `<link rel="stylesheet" href="/build/assets/app-<hash>.css">`
- That CSS file itself returns **200**, and contains real generated Tailwind
  output (e.g. `text-blue-600{color:var(--color-blue-600)}`) - Tailwind's
  automatic content detection found the class straight out of the `.php`
  view file, no config needed
- `/about` and the `/nope` 404 case both still work correctly

The static-file passthrough check at the top of `public/index.php` is not
optional decoration - without it, `/build/assets/app-*.css` 404s (the router
has no route for it) and the page loads completely unstyled. If your styles
aren't showing up, check that guard first.

**Phase 3 is done.** Router, MVC, and Tailwind/Vite are all working
together. Phase 4 starts building the real product catalog on Session 15.
