# Session 0 — Reference notes

If your setup matches this, you're ready for Session 1:

- `public/index.php` served at `http://localhost:8000` prints your PHP
  version and confirms `pdo_mysql` is loaded.
- `test-db-connection.php`, run with `php test-db-connection.php`, prints
  `Connected successfully to pos_app!` after you create the `pos_app`
  database in MariaDB (Laragon's default) and adjust the `$user`/`$pass`
  variables to match your local setup.
- `composer install` completes without errors (an empty `vendor/` is fine —
  we have no real dependencies yet).
- You have a fork of this repo, a local clone, and at least one commit
  pushed to your fork on a branch you created yourself.

Nothing here uses classes or PDO properly yet - that's coming in Sessions
1-9. This session is purely "does the toolchain work."
