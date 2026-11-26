# Testing

This page records checks run against the current workspace. A result is marked
as passed only when the corresponding command was executed.

## Latest local checks

**Verified:** 2026-11-26 · **PHP:** 8.5.12

| Check | Result |
| --- | --- |
| PHP syntax | Passed: 83 PHP files, 0 failures |
| View rendering | Passed: 16 views in Arabic and English (32 renders) |
| Static consistency | Passed: no missing translations, icons or literal assets |
| PHP strict types | Passed: all 74 scanned application PHP files |
| Database-backed workflows | Not run during this verification |
| Browser, responsive and accessibility checks | Not run during this verification |

## Reproduce the local checks

Run these commands from the repository root.

### PHP syntax

```powershell
$files = Get-ChildItem -Recurse -File -Filter *.php
$fail = 0
foreach ($file in $files) {
    $result = & php -l $file.FullName 2>&1
    if ($LASTEXITCODE -ne 0) {
        $fail++
        Write-Output $result
    }
}
Write-Output ("PHP files checked: {0}; failures: {1}" -f $files.Count, $fail)
```

Latest result:

```text
PHP files checked: 83; failures: 0
```

### Database-free view smoke test

```powershell
php tools/render_smoke_test.php
```

The smoke test renders the application templates using fixture data without
connecting to MySQL. Latest result:

```text
16 Arabic views passed
16 English views passed
All view smoke tests passed.
```

### Static consistency

```powershell
php tools/check_static.php
```

This checks translation keys, icon names, literal asset paths and strict type
declarations. Latest result:

```text
AR missing translation keys: 0
EN missing translation keys: 0
Unknown icon names: 0
Missing literal assets: 0
PHP files without strict_types: 0
PHP files scanned: 74
Static consistency check passed.
```

## Checks requiring a configured environment

The following workflows need a running, configured MySQL instance and should
be verified before deployment:

- Administrator sign-in, session expiration and login throttling.
- Teacher invitation creation, expiry and activation.
- CSRF rejection and server-side authorization for all administration routes.
- Post and category create, edit, publish, filter and delete workflows.
- Cover selection, HTTPS URL validation and JPEG/PNG/WebP upload limits.
- Public pages hiding drafts and respecting category visibility.
- Arabic RTL and English LTR rendering at mobile and desktop widths.
- Keyboard navigation, focus visibility, labels and form error announcements.
- HTTP response headers and asset delivery over the intended deployment setup.

Record the command, environment and observed result here when these checks are
run. Do not mark an item passed based on code inspection alone.
