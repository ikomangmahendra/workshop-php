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
- MySQL 8.4 (via Laragon)
- Composer
- Node.js + npm
- Git + a GitHub account
- VS Code (recommended)

Start with [`docs/lessons/session-00.md`](docs/lessons/session-00.md).
