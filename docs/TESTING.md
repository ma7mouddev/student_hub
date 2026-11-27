# Testing

This page records checks actually run against the workspace. A result is marked
as passed only when the corresponding command was executed and its output read.

## Latest verification — 2026-11-27

**Environment:** PHP 8.5.12 (CLI and Apache module), Apache 2.4.65,
MariaDB 10.11.16 (temporary isolated instance).

| Check | Result |
| --- | --- |
| PHP syntax | Passed: 81 PHP files, 0 failures |
| View rendering | Passed: 16 views × 2 locales = 32 renders |
| Static consistency | Passed: 74 files, 0 missing keys/icons/assets, 0 files without `strict_types` |
| SQL import into MariaDB 10.11 | Passed: all three files imported, 6 tables, 5 published + 1 draft, 4 categories |
| Database-backed HTTP flows | Passed: 49 checks, 0 failures |
| Real XAMPP MariaDB at 3306 | Not verified: its `root` password is not available in this workspace |
| Browser responsive/keyboard/accessibility audit | Not run with this delivery |
| Performance trace / Lighthouse | Not run |

## Reproduce the database-free checks

Run these from the repository root with the XAMPP PHP binary:

```powershell
$files = Get-ChildItem -Recurse -File -Filter *.php |
    Where-Object { $_.FullName -notmatch '\\(Skills|\.memory|\.opencode)\\' }
$fail = 0
foreach ($f in $files) {
    $out = & C:\xampp\php\php.exe -l $f.FullName 2>&1
    if ($LASTEXITCODE -ne 0) { $fail++; Write-Output $out }
}
Write-Output ("PHP files checked: {0}; failures: {1}" -f $files.Count, $fail)

C:\xampp\php\php.exe tools\render_smoke_test.php
C:\xampp\php\php.exe tools\check_static.php
```

Observed on 2026-11-27:

```text
PHP files checked: 81; failures: 0
All view smoke tests passed.
AR missing translation keys: 0
EN missing translation keys: 0
Unknown icon names: 0
Missing literal assets: 0
PHP files without strict_types: 0
PHP files scanned: 74
Static consistency check passed.
```

The smoke test uses fixture data and does not connect to a database.

## SQL import verification

A temporary MariaDB 10.11.16 datadir was created in the local temp folder on
port 3307. No XAMPP service, data directory or configuration was changed.

```powershell
& C:\xampp\mysql\bin\mysql_install_db.exe --datadir=$testRoot --port=3307
& C:\xampp\mysql\bin\mysqld.exe "--defaults-file=$testRoot\my.ini" --console
$client = 'C:\xampp\mysql\bin\mysql.exe'
foreach ($f in @('database\01_create_database.sql',
                 'database\02_tables.sql',
                 'database\03_seed_data.sql')) {
    & $client --host=127.0.0.1 --port=3307 --user=root `
        --default-character-set=utf8mb4 --execute="source $f"
}
```

Observed: each import exited 0. A follow-up PDO query confirmed six tables,
`admin@studenthub.com` with `must_change_password = 1`, the seeded Argon2id
password verifying as `true`, four categories, five published and one draft
post, correct UTF-8 Arabic text, and zero orphan posts.

## Database-backed HTTP verification

For this check only, `config/database.php` was temporarily pointed at port
3307, then restored to the XAMPP default port 3306. The test script lived in
the local temp folder, not in the deliverable. It drove the real site over
`http://localhost/Student_Learning_Hub/` with a cookie jar and real CSRF tokens.

Covered:

- Public home, archive, article, search, category filter, clamped pagination,
  about, language switch and English LTR output.
- Login form, CSRF rejection, invalid credentials, valid login, forced password
  change, dashboard and admin list pages.
- Category create/edit/delete and post create/edit/delete, including a real
  PNG cover upload saved under `public/uploads/covers/`.
- Teacher invitation creation, activation and teacher account creation.
- Logout, session clearing, admin route protection and CSRF rejection on logout.

Observed:

```text
=== Result ===
Passed: 49; Failed: 0
TEST EXIT:0
```

All temporary sessions, logs and uploaded test images were removed afterwards.

### CSRF status code

`verify_csrf()` responds with **422**, not the non-standard 419. On this
Apache 2.4.65 + PHP 8.5.12 installation a direct probe showed that status 418
and 419 are converted to 500, which would hide the real error. Status 422 is
delivered correctly and uses the same "form expired" translation.

## Checks still required before production

- Run the site against the owner's real XAMPP MariaDB instance on port 3306
  with its actual `root` password (or a dedicated least-privilege account).
- Repeat the public and admin flows in a real browser at 360/768/1280 px,
  checking RTL/LTR, keyboard navigation and focus visibility.
- Confirm throttling with five consecutive failed sign-ins (the isolated run
  covered invalid sign-in but not the five-attempt lockout threshold).
- Review the 106-item security matrix in `docs/SECURITY.md`.
- Decide on Git remote and repository visibility before any push.

Do not convert any pending row into "passed" without a command and its output.
