# Testing

## Status summary

| Area | Status on 2026-11-26 |
| --- | --- |
| PHP syntax | Passed: 74 files, 0 failures |
| Database-free view rendering | Passed: 16 views × 2 locales = 32 renders |
| Static consistency check | Passed: 68 files, 0 missing keys/assets/icons |
| Runtime prerequisites | Passed: PHP 8.5.12, `pdo_mysql`, Argon2id |
| Seed password hash | Passed: `password_verify()` returns true |
| HTTP asset delivery | Passed: CSS and hero image return 200 |
| HTTP application boot | Partially verified: returns the expected 503 setup page while MySQL credentials are unavailable |
| Security headers | Confirmed on the HTTP 503 response |
| MySQL integration | Blocked: root authentication is unavailable |
| Login throttle, CRUD and CSRF against MySQL | Blocked by the same database issue |
| Browser responsive/RTL/keyboard checks | Not yet run against a database-backed instance |

No test in this document is claimed as passed unless the command was executed
and its result is shown.

## Environment used

```text
PHP 8.5.12 (cli)
pdo_mysql: loaded
PASSWORD_ARGON2ID: available
Apache 2.4.65 (Win64) OpenSSL/3.5.1 PHP/8.5.12
MySQL client: C:\Program Files\MySQL\MySQL Server 8.0\bin\mysql.exe
Application URL: http://localhost/Student_Learning_Hub/public/
```

The application PHP extensions confirmed present are `openssl`, `fileinfo`,
`mbstring`, `hash`, `session`, `json`, `curl`, `exif` and `pdo_mysql`.
`gd`, `zip`, `intl` and `sodium` are not required by the current feature set
and are absent.

## 1. PHP syntax

Command, run from the project root:

```powershell
$files = Get-ChildItem -Recurse -File -Filter *.php |
    Where-Object { $_.FullName -notmatch 'Student_Learning_Hub_DeepSeek_Handoff' }
$fail = 0
foreach ($f in $files) {
    $out = & php -l $f.FullName 2>&1
    if ($LASTEXITCODE -ne 0) { $fail++; Write-Output $out }
}
Write-Output ("PHP files checked: {0}; failures: {1}" -f $files.Count, $fail)
```

Result:

```text
PHP files checked: 74; failures: 0
```

This includes the new category edit controller, shared category form and all
application, config, database, public, storage and tools PHP files. The
archived handoff folder is excluded because it is not part of the delivered
application.

## 2. Database-free view smoke test

Command:

```powershell
php tools/render_smoke_test.php
```

The test boots the real application, sets a representative request, supplies
fixture data, and renders every view/layout pair in Arabic and English. It does
not connect to MySQL.

Result (abridged; every line was `PASS`):

```text
Locale: ar
  PASS home (17558 bytes)
  PASS posts (10022 bytes)
  PASS post (10429 bytes)
  PASS about (9435 bytes)
  PASS login (5096 bytes)
  PASS dashboard (11994 bytes)
  PASS admin-posts (13316 bytes)
  PASS post-form (17808 bytes)
  PASS post-delete (8978 bytes)
  PASS categories (10983 bytes)
  PASS category-form (11565 bytes)
  PASS category-edit (11553 bytes)
  PASS category-delete (8836 bytes)
  PASS password (9834 bytes)
  PASS error (2385 bytes)
  PASS setup (3189 bytes)
Locale: en
  PASS home (16429 bytes)
  PASS posts (9424 bytes)
  PASS post (9755 bytes)
  PASS about (8789 bytes)
  PASS login (4884 bytes)
  PASS dashboard (11607 bytes)
  PASS admin-posts (12832 bytes)
  PASS post-form (17084 bytes)
  PASS post-delete (8618 bytes)
  PASS categories (10577 bytes)
  PASS category-form (11138 bytes)
  PASS category-edit (11119 bytes)
  PASS category-delete (8534 bytes)
  PASS password (9375 bytes)
  PASS error (2205 bytes)
  PASS setup (2939 bytes)

All view smoke tests passed.
```

## 3. Static consistency check

Command:

```powershell
php tools/check_static.php
```

The check verifies that every `t('…')` key exists in both locales, every
`icon('…')` name exists in the icon helper, every literal `asset('…')` path
exists on disk, and every scanned PHP file declares `strict_types=1`.

Result:

```text
AR missing translation keys: 0
EN missing translation keys: 0
Unknown icon names: 0
Missing literal assets: 0
PHP files without strict_types: 0
PHP files scanned: 68
Static consistency check passed.
```

This check is database-free and should be run after any view, locale, icon or
asset change.

## 4. Runtime prerequisites

Command:

```powershell
php -r "echo PHP_VERSION, ' ', PHP_SAPI, PHP_EOL;
echo extension_loaded('pdo_mysql') ? 'pdo_mysql yes' : 'pdo_mysql no', PHP_EOL;
echo defined('PASSWORD_ARGON2ID') ? 'argon2id yes' : 'argon2id no', PHP_EOL;"
```

Result:

```text
8.5.12 cli
pdo_mysql yes
argon2id yes
```

## 5. Seed password hash

The seed hash for the initial password was checked with PHP's
`password_verify()` against `Admin@2026!SLH`. Result: `true`. The hash is
Argon2id (`$argon2id$...`). The account is seeded with
`must_change_password = 1`, and the application now enforces that flag on every
admin page.

## 6. HTTP checks without a configured database

Commands:

```powershell
curl.exe -s -I http://localhost/Student_Learning_Hub/public/
curl.exe -s -I http://localhost/Student_Learning_Hub/public/assets/css/app.css
```

Observed results:

```text
GET /Student_Learning_Hub/public/               -> 503 (setup page, expected)
GET /Student_Learning_Hub/public/assets/css/app.css -> 200, 69,125 bytes
GET /Student_Learning_Hub/public/assets/img/hero.jpg -> 200, 105,843 bytes
```

Response headers on the 503 page included:

```text
X-Content-Type-Options: nosniff
X-Frame-Options: DENY
Referrer-Policy: strict-origin-when-cross-origin
Permissions-Policy: camera=(), microphone=(), geolocation=(), payment=()
Cross-Origin-Opener-Policy: same-origin
Content-Security-Policy: default-src 'self'; base-uri 'self';
  form-action 'self'; frame-ancestors 'none'; object-src 'none';
  img-src 'self' data:; font-src 'self'; style-src 'self' 'unsafe-inline';
  script-src 'self'
Set-Cookie: slh_session=...; path=/; HttpOnly; SameSite=Lax
```

Static assets now also return `Cache-Control: public, max-age=604800, immutable`.
Compression is configured conditionally through `mod_deflate` and is not
claimed as verified because the module was not confirmed active.

`X-Powered-By` is now removed by the application. The 503 is the intended
setup response because `config/local.php` is absent and no application database
account exists yet.

## 7. Database integration: blocked

Command:

```powershell
& 'C:\Program Files\MySQL\MySQL Server 8.0\bin\mysql.exe' `
  --host=127.0.0.1 --port=3305 --user=root --connect-timeout=3 `
  --batch --skip-column-names --execute "SELECT 1;"
```

Result:

```text
ERROR 1045 (28000): Access denied for user 'root'@'localhost' (using password: NO)
EXIT: 1
```

Consequences:

- `student_learning_hub` and `student_learning_hub_test` have not been
  imported in this environment.
- `slh_app` has not been created.
- `config/local.php` has not been generated.
- Login, throttling, CRUD, CSRF, pagination and ownership checks have not been
  exercised against MySQL.
- phpMyAdmin 5.2.3 currently targets MariaDB on port 3306, not the MySQL
  Community Server on port 3305. Reconfiguring it requires a backup and the
  owner's explicit approval.

The blocker is credentials, not application code. Do not guess or reset the
MySQL root password without authorization.

## 8. Tests to run once the database is available

### Setup and import

```powershell
powershell -ExecutionPolicy Bypass -File tools/setup_database.ps1
```

Expected: schema and seed import, `slh_app` created, local config written, and
the script reports the seeded post count.

### Authentication and authorization

1. Open `/public/login.php`; submit an invalid email and empty password and
   confirm field errors.
2. Submit five wrong passwords; confirm the throttle message and lockout.
3. Sign in with the seeded account; confirm redirect to the password page.
4. Try to open `/public/admin/posts.php` before changing the password; confirm
   the redirect back to the password page.
5. Change the password; confirm the flash message, new hash and cleared
   `must_change_password` flag.
6. Sign out; confirm the session cookie is cleared and an admin URL redirects
   to sign-in.
7. Submit a form with the CSRF token removed; confirm 419 and no write.

### Content workflows

1. Create a category with valid bilingual data; confirm it appears publicly
   when active and disappears when hidden.
2. Create a second category with a duplicate slug; confirm the server error.
3. Edit a category; confirm the public name and ordering change.
4. Try to delete a category with posts; confirm refusal and unchanged count.
5. Delete an empty category; confirm success and audit entry.
6. Create a draft post; confirm it is absent from public lists and returns 404
   by direct ID.
7. Publish the post; confirm it appears in the archive and on its article page.
8. Edit the post, clear required fields, and confirm no write occurs.
9. Delete a post; confirm the GET confirmation, POST action and audit entry.
10. Search and filter the archive; confirm pagination clamps and empty states.

### Browser and accessibility checks

- 360 px, 768 px and 1280 px widths: no horizontal overflow, readable type,
  working mobile navigation.
- Arabic RTL and English LTR: logical spacing, mirrored navigation, correct
  form direction for each language.
- Keyboard only: skip link, menu toggle, all form controls, error summary
  focus, dialogs/confirmation buttons and visible focus rings.
- Reduced motion: transitions disabled.
- Image dimensions and font loading: no layout shift; all local assets return
  200.
- Screen-reader smoke check on labels, headings, landmarks, flash messages and
  table headers.

Record the exact commands, browser versions and outcomes here after running
them. Do not mark an item complete from inspection alone.
