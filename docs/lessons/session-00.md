# Session 0 — Environment & Git Setup

## Goal

By the end of this session, everything you need for the next 6 months is
installed, verified, and you know the git workflow you'll use every session.
No PHP code is written yet beyond a couple of tiny check scripts.

## What you need

1. **Laragon** (Windows) — bundles Apache/Nginx, PHP, MySQL, all in one
2. **Composer** — PHP's package manager
3. **Node.js + npm** — for the Tailwind/Vite build pipeline (used from Session 13 onward)
4. **Git** + a **GitHub account**
5. **VS Code** (recommended editor)

## 1. Install Laragon

1. Download Laragon Full from https://laragon.org/download/ and install it.
2. Open Laragon → click **Start All**. Apache and MySQL/MariaDB should both go
   green.
3. Laragon ships with a recent PHP version by default. We want **PHP 8.4 or
   newer**. In Laragon: `Menu → PHP → Version` to see what's installed. If
   8.4+ isn't listed, use `Menu → PHP → Get More Versions...` (or Laragon's
   version manager) to download PHP 8.5 (or the newest 8.4.x if 8.5 isn't
   packaged yet).
4. Open a terminal (Laragon has a built-in one: `Menu → Terminal`) and run:
   ```bash
   php -v
   ```
   Confirm it reports **8.4.x or 8.5.x**.
5. Laragon defaults to **MariaDB**, not MySQL — that's expected and fine.
   MariaDB speaks the same protocol MySQL does, and PHP's `pdo_mysql`
   extension (which we use from Session 9 onward) connects to it exactly the
   same way. You don't need to swap it out for real MySQL for this course.

## 2. Install Composer

1. Download from https://getcomposer.org/download/ (Windows installer).
2. During install, point it at the `php.exe` inside your Laragon PHP folder
   (e.g. `C:\laragon\bin\php\php-8.5.x\php.exe`).
3. Verify:
   ```bash
   composer -V
   ```

## 3. Install Node.js + npm

1. Download the **LTS** installer from https://nodejs.org and install it.
2. Verify:
   ```bash
   node -v
   npm -v
   ```
   We won't use these until Session 13 — just confirm they're installed now
   so it's one less thing to debug later.

## 4. Install Git & create a GitHub account

1. Download Git from https://git-scm.com/downloads and install it (defaults
   are fine).
2. Verify:
   ```bash
   git --version
   ```
3. If you don't already have one, create a free account at https://github.com.

## 5. Fork and clone this repo

1. On GitHub, open this repo and click **Fork** — this creates your own copy
   under your account.
2. Clone **your fork** (not the original) to your machine:
   ```bash
   git clone https://github.com/<your-username>/workshop-php.git
   cd workshop-php
   ```
3. Check out this session's starting point:
   ```bash
   git checkout session-00-start
   ```

## 6. Git primer

You'll use these commands every session. Try each one now:

```bash
# See which branch you're on and what's changed
git status

# Create your own working branch off the session's start branch
git checkout -b my-session-00

# After editing files, stage and commit your changes
git add -A
git commit -m "Session 0: verify environment"

# Push your branch to YOUR fork on GitHub
git push origin my-session-00

# Later, to compare against the reference solution:
git diff session-00-end
```

Key ideas:
- `git status` — what's changed and what's staged
- `git add` — stage changes to be committed
- `git commit` — save a snapshot with a message
- `git checkout -b <name>` — create and switch to a new branch
- `git push origin <branch>` — upload your branch to your fork on GitHub

You don't need anything fancier than this for now.

## 7. Set up the project

From inside the repo, on your `my-session-00` branch:

```bash
composer install
```

This should create a `vendor/` folder (currently empty of real packages —
we're just proving Composer itself works). You'll start actually using it in
Session 5.

## 8. Verify everything works together

Serve the project with Laragon (point a Laragon virtual host at this
project's `public/` folder, or run PHP's built-in server for now):

```bash
php -S localhost:8000 -t public
```

Visit `http://localhost:8000` — you should see your PHP version and whether
the `pdo_mysql` extension is loaded.

Next, create a database for the workshop. Open Laragon → **Database** (or
HeidiSQL) and create a database called `pos_app`. Then run:

```bash
php test-db-connection.php
```

Open `test-db-connection.php` and edit the `$host`, `$db`, `$user`, `$pass`
variables at the top to match your local MariaDB setup. Laragon's default is
often user `root` with an empty password, **but check your own setup** —
Laragon's database panel (or HeidiSQL, bundled with Laragon) shows the actual
credentials your install is using; use those, not a guess. You should see
`Connected successfully to pos_app!`. Don't worry about *how* this script
works yet — PDO is properly taught in Session 9. For now it's just a working
proof that PHP can talk to your local database.

## Self-check checklist

- [ ] `php -v` reports 8.4 or newer
- [ ] `composer -V` runs without error
- [ ] `node -v` and `npm -v` both run without error
- [ ] `git --version` runs without error
- [ ] You have your own fork of this repo on GitHub
- [ ] You cloned your fork locally and checked out `session-00-start`
- [ ] You created a branch, committed, and pushed it to your fork
- [ ] `http://localhost:8000` shows your PHP version and confirms `pdo_mysql`
      is loaded
- [ ] `pos_app` database exists in MariaDB
- [ ] `php test-db-connection.php` prints `Connected successfully to pos_app!`

If every box is checked, compare your setup notes against `session-00-end`
and move on to [Session 1](session-01.md).
