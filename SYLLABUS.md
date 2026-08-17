# Native PHP Workshop: Build a Point-of-Sale Web App

A self-paced, 6-month course for two senior high school students, taking them from
basic procedural PHP to a working, self-built POS (Point of Sale) web application
using native PHP with full OOP — no framework.

This document is the **syllabus/outline only**. Lesson content, starter code, and
solution branches are written session-by-session after this outline is approved.

---

## 1. Who this is for

- Two senior high school students, self-paced, no live sessions
- Already know: variables, arrays, functions, control structures, basic form
  handling (`$_GET`/`$_POST`) in procedural PHP
- Do **not** yet know: OOP, PDO/databases, Composer, or git
- Windows, using **Laragon** for local PHP/MySQL/Node

## 2. Format

| | |
|---|---|
| Duration | 6 months |
| Pace | ~4–6 hrs/week per student |
| Structure | 25 sessions (Session 0 + Sessions 1–24), ~weekly, with buffer weeks built in for catch-up |
| Delivery | Written Markdown lessons in this repo, fully self-paced |
| Support | Async chat channel (Discord/WhatsApp) for when stuck — not a substitute for the self-check checkpoints, but there for real blockers |
| Assessment | Informal — self-check checkpoints per session, no grading |

## 3. Tech stack & versions

Pinned as of course start (Aug 2026); verified in Module 0 and re-checked if the
course runs long enough for a major version bump to matter.

- **PHP 8.5** (latest stable) — full OOP, no framework
- **Composer** — used *only* for PSR-4 autoloading, not for pulling in a framework
- **MariaDB** (Laragon's default database engine, MySQL-protocol-compatible)
  via **PDO** (prepared statements throughout — no raw string interpolation
  into SQL, taught as a hard rule from Session 8 onward). PDO's `mysql:` DSN
  and driver work identically against MariaDB, so nothing in this course
  changes if a student's Laragon install has MySQL proper instead — the two
  are interchangeable for everything taught here.
- **Tailwind CSS v4.3** — CSS-first config (`@import "tailwindcss"`, `@theme`),
  taught as real utility-class fundamentals + a copyable recipe sheet, not a
  pre-built UI kit
- **Vite** with `@tailwindcss/vite` — the build pipeline for CSS (and JS if ever
  needed)
- **Git** — clone/branch/commit/push, taught from zero in Module 0
- Explicitly **out of scope**: automated testing (PHPUnit), deployment/hosting

## 4. How this repo works

- This repo (`workshop-php`) is the **canonical authoring repo** — it holds the
  lessons and one reference ("gold") solution.
- Each session has two branches:
  - `session-XX-start` — the skeleton/starter state for that session
  - `session-XX-end` — the reference solution for that session
- Each student **forks this repo into their own repo** and does their own work
  there, branching off `session-XX-start` each week. If stuck, they can diff
  their work against `session-XX-end` at any point.
- `main` tracks the final reference implementation.

## 5. Final project scope

**Required (core) scope** — every student must reach this:
- Product catalog (list, add, edit, delete)
- Shopping cart
- Checkout that records a sale
- Printable/viewable receipt
- Inventory stock decrements on sale

**Stretch scope** (bonus modules, Sessions 22–24, only if time allows):
- Login + roles (cashier vs. admin)
- Sales/reports dashboard

**Explicitly out of scope for this course:** automated tests, deployment to a
live host.

## 6. Self-check checkpoints

Every session ends with a short checklist and an "expected output" description
(and, where relevant, sample data) so a student can verify they're on track
without live feedback — e.g. "your cart page should show 3 items with a subtotal
of $47.50 when you add these 3 sample products."

---

## 7. Session-by-session outline

### Phase 0 — Setup

| # | Title | Objectives | Branches |
|---|---|---|---|
| 0 | Environment & Git Setup | Install/verify Laragon (PHP 8.5, MySQL 8.4), Composer, Node/npm; install Git + create GitHub account; clone → branch → commit → push → fork workflow; set up VS Code | `session-00-start` / `session-00-end` |

### Phase 1 — OOP PHP Foundations (Sessions 1–6)

| # | Title | Objectives |
|---|---|---|
| 1 | Classes & Objects | Define a class, instantiate objects, properties, methods |
| 2 | Constructors & Encapsulation | Constructors, `public`/`private`/`protected`, getters/setters |
| 3 | Inheritance & Polymorphism | `extends`, method overriding, `parent::` |
| 4 | Interfaces & Abstract Classes | Contracts vs. base implementations, when to use each |
| 5 | Namespaces & Composer Autoloading | `namespace`, PSR-4, `composer.json`, `composer dump-autoload` |
| 6 | Exceptions & Error Handling | `try`/`catch`/`finally`, custom exception classes, when to throw |

*Each session's exercise builds small standalone classes (e.g. a `Product`,
`Money` value object) that get reused once the real app starts in Phase 3.*

### Phase 2 — Database Layer (Sessions 7–10)

| # | Title | Objectives |
|---|---|---|
| 7 | Designing the POS Database | ER diagram: `products`, `categories`, `sales`, `sale_items`, `inventory`; normalization basics |
| 8 | SQL Fundamentals & MySQL Setup | Verify MySQL 8.4, create schema, CRUD via raw SQL in a MySQL client |
| 9 | PDO Basics | Connecting, prepared statements, fetching rows, why prepared statements (SQL injection) |
| 10 | A Database/Repository Class | Wrap PDO in an OOP class per entity (e.g. `ProductRepository`) |

### Phase 3 — App Skeleton & Architecture (Sessions 11–13)

| # | Title | Objectives |
|---|---|---|
| 11 | Front Controller & Simple Router | Single `index.php` entry point, mapping URLs to actions without a framework |
| 12 | MVC-lite Structure | Organizing `Models/`, `Views/`, `Controllers/` folders; where logic lives |
| 13 | Tailwind v4 + Vite Setup | `@tailwindcss/vite`, `@theme`, utility-class fundamentals, the recipe sheet |

### Phase 4 — Core POS Build (Sessions 14–20)

| # | Title | Objectives |
|---|---|---|
| 14 | Layout & Navigation Shell | Shared header/footer via PHP includes, Tailwind layout |
| 15 | Product Catalog: Read | List + detail view wired to `ProductRepository` |
| 16 | Product Catalog: Write | Create/edit/delete forms, server-side validation |
| 17 | Shopping Cart | Session-based cart: add/remove/update quantity |
| 18 | Checkout | Creating a `sale` + `sale_items`, computing totals |
| 19 | Inventory Decrement | Stock reduces on sale, basic low-stock flag |
| 20 | Receipt | Generate and display/print a receipt for a completed sale |

### Phase 5 — Polish (Session 21)

| # | Title | Objectives |
|---|---|---|
| 21 | Validation & UX Polish Pass | Tighten error handling and Tailwind styling across every screen built so far |

**→ Core required scope is complete at the end of Session 21.**

### Phase 6 — Stretch / Bonus (Sessions 22–24)

| # | Title | Objectives |
|---|---|---|
| 22 | Authentication | Login form, sessions, password hashing (`password_hash`/`password_verify`) |
| 23 | Roles | Cashier vs. admin, simple access control |
| 24 | Reports Dashboard | Aggregate SQL queries (sales by day/product), simple summary view |

---

## 8. Open items for your review

- ~~MySQL 8.4 vs 9.7 LTS~~ — superseded: the actual dev machine only has
  **MariaDB 10.11** available (Laragon's default), not MySQL. Since PDO
  targets MariaDB identically to MySQL, the course now targets MariaDB
  throughout instead of asking students to swap Laragon's default engine.
- **25 sessions vs. your "~24" estimate**: Session 0 (setup) pushes the count to
  25; still fits comfortably inside 6 months (~26 weeks) with one buffer week.
- Branch naming (`session-XX-start`/`session-XX-end`) is my proposed convention —
  easy to change before any content is written if you prefer something else.

Let me know if this structure looks right, or if any session needs to move,
split, merge, or change scope before I start writing Session 0's content.
