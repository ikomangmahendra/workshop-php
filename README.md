# Native PHP Workshop: Build a Point-of-Sale Web App

A self-paced, 6-month, native-PHP-OOP workshop that ends with a working POS
(Point of Sale) web app. See [SYLLABUS.md](SYLLABUS.md) for the full outline.

## How to use this repo

This repo is the **canonical version** — it holds every session's lesson and a
reference ("gold") solution. You should **fork it into your own GitHub
account**, then clone your fork locally. Don't push your work back here;
push to your own fork.

Each session has two branches:

- `session-XX-start` — the state of the project *before* that session's work
- `session-XX-end` — the reference solution *after* that session's work

Workflow for a session:

```bash
git checkout session-XX-start
git checkout -b my-session-XX     # your own working branch, based on the starting point
# ... do the session's lesson (docs/lessons/session-XX.md) ...
git add -A
git commit -m "Session XX: <what you built>"
git push origin my-session-XX
```

If you get stuck, compare your work against `session-XX-end` — that's the
reference solution for that session. It's fine to peek, but try the self-check
checklist at the end of the lesson first.

## Requirements

- PHP 8.4+ (via Laragon)
- MariaDB (Laragon's default database engine — MySQL works identically for
  everything this course does, via PDO)
- Composer
- Node.js + npm
- Git + a GitHub account
- VS Code (recommended)

Start with [`docs/lessons/session-00.md`](docs/lessons/session-00.md). There
are 25 sessions total (Session 0 + Sessions 1-24): Sessions 0-21 are the
required core scope, Sessions 22-24 are optional stretch features
(authentication, roles, a reports dashboard). See
[`docs/tailwind-recipes.md`](docs/tailwind-recipes.md) for the copyable
Tailwind class patterns used throughout.
