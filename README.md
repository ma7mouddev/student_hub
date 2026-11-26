# Student Learning Hub

Student Learning Hub is a bilingual reading platform for students and a small,
focused content-management area for the editor who runs it. Arabic is the
default language and English is available everywhere.

The application is built with plain PHP 8.5 and Oracle MySQL Community Server.
It uses PDO prepared statements, server-rendered HTML, Bootstrap 5.3.9 served
from the project, and a small amount of vanilla JavaScript. There is no PHP
framework, no Composer dependency and no Node.js build step.

## What the site does

**Public site**

- Home page with a photographic hero, learning paths and recent articles.
- Article archive with keyword search, category filter, status-aware
  pagination and featured content.
- Article pages with a reading-time estimate, related articles and readable
  bilingual typography.
- About page describing the editorial purpose of the hub.
- Full Arabic RTL and English LTR interfaces, remembered per session.

**Administration**

- Single-administrator sign-in with Argon2id password hashing, login
  throttling and session timeouts.
- Forced password change after the first sign-in.
- Post list with filters, create, edit, publish/draft and confirmed deletion.
- Category list with create, edit, visibility, ordering and confirmed
  deletion. Categories that still contain posts cannot be deleted.
- Dashboard totals and a recent activity log.
- CSRF protection on every state-changing request; audit records for sign-in,
  content changes and password changes.

## Requirements

| Component | Version used |
| --- | --- |
| PHP | 8.5.12, with `pdo_mysql`, `openssl`, `fileinfo`, `mbstring`, `json` and `session` |
| Database | Oracle MySQL Community Server 8.0 or later |
| Web server | Apache from XAMPP |
| Interface | Bootstrap 5.3.9, vendored in `public/assets/vendor` |

The configured development URL is
`http://localhost/Student_Learning_Hub/public/`.

## Installation

1. Place the project at `C:\xampp\htdocs\Student_Learning_Hub`.
2. Make sure MySQL Community Server is listening on port `3305`.
3. Run the database setup script from PowerShell:

   ```powershell
   powershell -ExecutionPolicy Bypass -File tools/setup_database.ps1
   ```

   The script imports `database/schema.sql` and `database/seed.sql`, creates
   the least-privilege account `slh_app`, and writes the gitignored
   `config/local.php` with random secrets. The MySQL administrator password is
   requested interactively and is never written to disk.

4. Start Apache and open `http://localhost/Student_Learning_Hub/public/`.

If the database is not configured yet, the application shows a setup page with
HTTP 503 instead of leaking connection details.

See [docs/SETUP.md](docs/SETUP.md) for the manual setup path, phpMyAdmin notes
and troubleshooting.

## First sign-in

The seed creates one administrator:

- Email: `admin@slh.local`
- Initial password: `Admin@2026!SLH`

The dashboard refuses every other admin page until this password is replaced.
Never keep the initial password on a deployed copy.

## Project layout

```text
app/            Application code: core services and Academy Core features
config/         Non-secret configuration and the local config template
database/       MySQL schema and bilingual seed content
docs/           Architecture, database, security, testing and setup guides
public/         Web root: entry scripts, CSS, JavaScript, fonts and images
storage/        Logs, sessions and cache (not web-accessible)
tools/          Database setup and view smoke test
```

## Verification

Run the checks that do not need a database:

```powershell
php -l <file>                    # syntax check, repeated for every PHP file
php tools/render_smoke_test.php  # 16 views in Arabic and English
```

Current results are recorded in [docs/TESTING.md](docs/TESTING.md). Database
integration, HTTP and browser checks require a configured MySQL instance and
are listed there with their real status.

## Security

Passwords are hashed with Argon2id. Sessions use HttpOnly, SameSite cookies,
strict mode and idle/absolute timeouts. All queries use prepared statements.
Output is escaped through a single `e()` helper. Authorization is enforced on
the server, including ownership and role checks; hidden interface elements are
never treated as permission. Security headers include a Content Security
Policy and frame denial.

Report or review security decisions in [docs/SECURITY.md](docs/SECURITY.md).
Do not place credentials, exports or student files in `public/`.

## Documentation

- [Architecture](docs/ARCHITECTURE.md)
- [Database](docs/DATABASE.md)
- [Features](docs/FEATURES.md)
- [Security](docs/SECURITY.md)
- [Testing](docs/TESTING.md)
- [Setup](docs/SETUP.md)
- [Assets and image credits](docs/ASSETS_AND_IMAGE_CREDITS.md)
- [Skills inventory](docs/SKILLS_INVENTORY.md)

## Credits

Photography is from Pexels under the Pexels licence. Fonts are Amiri and
Source Serif 4 under the SIL Open Font License 1.1. Bootstrap 5.3.9 is MIT
licensed. Exact source URLs, authors and local files are listed in
[docs/ASSETS_AND_IMAGE_CREDITS.md](docs/ASSETS_AND_IMAGE_CREDITS.md).
