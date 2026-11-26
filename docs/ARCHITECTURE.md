# Architecture

## Overview

Student Learning Hub is a server-rendered PHP application organised around a
small core and one feature module, **Academy Core**. There is no framework and
no routing table: each public URL maps to a PHP entry script inside `public/`.
That script validates the request, calls repositories and validators, and asks
the view layer to render a template inside a shared layout.

```text
HTTP request
    │
    ▼
public/*.php  ──►  app/bootstrap.php
                       ├─ autoloader and helpers
                       ├─ configuration (config/*.php + config/local.php)
                       ├─ error handler and UTC clock
                       ├─ session start and timeout checks
                       ├─ security headers
                       └─ locale selection
    │
    ▼
Feature repository / validator / auth service
    │
    ▼
PDO (MySQL, prepared statements, UTC)
    │
    ▼
View template + shared layout (public, auth, admin or error)
```

## Directory responsibilities

| Path | Responsibility |
| --- | --- |
| `app/Core` | Framework-independent services: database connection, security, configuration, errors, URL building and view rendering |
| `app/Shared` | Layouts, reusable components, localization and formatting shared by all features |
| `app/Features/AcademyCore` | Public pages, posts, categories, authentication, dashboard and activity |
| `public/` | The only web-accessible directory; entry scripts and local assets |
| `config/` | Non-secret defaults; `config/local.php` holds credentials and is ignored by Git |
| `database/` | Schema and bilingual seed data |
| `storage/` | Logs, sessions and cache; protected from direct web access |
| `tools/` | Database setup and the database-free view smoke test |
| `docs/` | Project documentation |

## Request lifecycle

1. **Bootstrap.** `app/bootstrap.php` is never exposed; every entry script
   requires it from outside the web root.
2. **Configuration.** `Config::load()` merges `config/app.php`,
   `database.php`, `security.php` and `media.php`, then overlays the optional
   `config/local.php`.
3. **Error handling.** `ErrorHandler` disables displayed errors, logs JSON
   records to `storage/logs/php-error.log`, and renders a safe error page with
   a reference code. Missing credentials raise `SetupException` and produce a
   503 setup page.
4. **Session.** `Session::start()` configures a strict, HttpOnly, SameSite=Lax
   cookie, checks idle and absolute timeouts, and regenerates expired
   sessions.
5. **Security headers.** `SecurityHeaders::send()` adds nosniff, frame denial,
   referrer policy, permissions policy, COOP, HSTS on HTTPS and the configured
   Content Security Policy.
6. **Localization.** A `lang` query parameter is validated against the allowed
   locales, stored in the session and removed with a 303 redirect. The
   translator loads Arabic or English messages with Arabic as the fallback.
7. **Authorization.** Admin entry scripts call `Auth::requireAdmin()`. The
   method validates the session, re-reads the administrator, enforces the
   role, and redirects accounts that still use their initial password to the
   password page.
8. **Action.** The script reads only the expected request method and fields,
   verifies CSRF for writes, validates input with a feature validator, and
   calls a repository.
9. **Render.** `View::render($view, $data, $layout)` resolves dot notation to a
   PHP template, buffers its output as `$content`, and includes the selected
   layout.

## Layers

### Core services

- `Connection` creates one PDO instance with exceptions, associative fetches,
  native prepared statements and `SET time_zone = '+00:00'`.
- `Session`, `Csrf`, `Password`, `AuditLogger` and `SecurityHeaders` isolate
  security behaviour.
- `Config`, `Url`, `Str`, `Flash`, `View` and `ErrorHandler` provide support
  services without business rules.

### Features

Each Academy Core feature owns its repository, validation and views. Public
controllers live in `public/`; there is deliberately no separate controller
namespace for this project size.

- **Posts:** `PostRepository` filters public and admin lists, counts, finds,
  creates, updates and deletes. `PostValidator` normalises bilingual fields,
  validates category and cover allowlists, enforces slug uniqueness, and sets
  `published_at` in UTC only when a post is published.
- **Categories:** `CategoryRepository` returns explicit columns with post
  counts, and supports create, update and delete. `CategoryValidator` validates
  bilingual names, slug, accent, visibility and sort order. Deletion is refused
  while posts reference the category.
- **Auth:** `Auth` centralises sign-in, throttling, session identity, role and
  initial-password checks. `AdminRepository` only exposes the columns needed by
  the session and password flows.
- **Activity:** `ActivityRepository` returns recent audit entries for the
  dashboard. Audit writes happen through `AuditLogger`.

### Views and layouts

Templates contain presentation only. They escape every dynamic value with
`e()` and use `t()` for text. Four layouts exist: public, auth, admin and error.
The admin layout includes the navigation, identity block, flash messages and
footer. Error and setup pages use the minimal error layout.

### Localization

`Translator` loads `locales/ar.php` or `locales/en.php` and falls back to
Arabic for missing keys. `Formatter` converts stored UTC timestamps to
`Africa/Cairo` and formats dates and reading time for the active locale.
Direction is derived from the locale and applied to `<html dir>`.

## Data flow rules

- All timestamps are stored in UTC and displayed in `Africa/Cairo`.
- Public queries only return published posts whose `published_at` is due.
- Admin queries require an authenticated session on the server.
- Writes are POST-only and CSRF-protected; deletion screens use GET for
  confirmation and POST for the action.
- Pagination values are integers, clamped to valid ranges, and passed to SQL
  as bound limits.
- SQL never concatenates user data. The only dynamic SQL fragments are fixed
  column lists and fixed filter clauses chosen by the application.

## Extension points

A new feature should follow the existing pattern:

1. Add repository and validator classes under `app/Features/AcademyCore/<Name>`.
2. Add views under the feature's `Views` directory.
3. Add a thin entry script in `public/` or `public/admin/`.
4. Add translations to both locale files.
5. Add the screen to `tools/render_smoke_test.php` with representative data.
6. Document user-facing behaviour in `docs/FEATURES.md` and test evidence in
   `docs/TESTING.md`.

## Known architectural limits

- The application is intentionally single-administrator. The schema reserves a
  role enum but no multi-user management UI exists.
- There is no media upload pipeline; covers are a fixed, licensed allowlist.
- The stylesheet is a single file split into commented responsibility
  sections. Further CSS splitting is desirable but is not required for the
  current feature set.
- There is no migration runner. Schema changes are applied with reviewed SQL
  and documented in `docs/DATABASE.md`.
