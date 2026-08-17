# Session 14 — Reference notes

Both `/` and `/about` now render identically wrapped in the shared layout:
same nav bar, same footer, only the `<main>` content differs. Verified via
`curl` against the built-in server.

`home/index.php` and `home/about.php` are down to one line each - just their
own content. Every future controller/view pair follows this same shape:
the view is a small fragment, `View::render()` handles wrapping it.
