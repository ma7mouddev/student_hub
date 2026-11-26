# Security

## Scope and status

This document records the controls implemented in the application and the
checks that have actually been performed. The original project brief included
a 106-item security matrix; **it has not been fully verified**. Nothing in this
document should be read as a claim that all 106 items pass. Items marked
“pending” require a configured database, HTTP access or manual browser review.

## Authentication

| Control | Implementation |
| --- | --- |
| Password hashing | Argon2id through `Password::hash()`; rehash on sign-in when parameters change |
| Unknown-account timing | A fixed dummy Argon2id hash is verified when the email does not exist |
| Login throttling | Five failed attempts per email and per hashed IP in 15 minutes, then a 15-minute lockout |
| Account status | Only `status = 'active'` administrators can authenticate or keep a session |
| Session fixation | `session_regenerate_id(true)` after sign-in, password change and session expiry |
| Initial password | `must_change_password` forces every admin page except the password page |
| Password strength | At least 12 characters, including a letter and a number; maximum 200 |
| Sign-out | POST + CSRF only; session data and cookie are destroyed |
| Roles | Destructive category/post deletion requires `super_admin`, checked server-side |

The application has one administrator and no registration, password-reset email
flow or MFA. Account recovery is an administrative database operation and is
not exposed in the interface.

## Sessions and cookies

- Session name `slh_session`.
- `HttpOnly`, `SameSite=Lax`, `Secure` automatically on HTTPS, path `/`.
- `session.use_strict_mode = 1` and `session.use_only_cookies = 1`.
- 30-minute idle timeout and 8-hour absolute timeout.
- Session ID length 48 with six bits per character.
- `storage/sessions` is provided for deployments that point
  `session.save_path` there. The default XAMPP setting is outside the project;
  in both cases the directory is not web-accessible.

## CSRF

- A 32-byte random token is stored in the session and rendered by
  `csrf_field()`.
- `verify_csrf()` uses `hash_equals()` and aborts with a 419 page when the token
  is missing or wrong.
- Tokens rotate after sign-in, password change and session invalidation.
- Every POST route verifies the token; deletion uses a GET confirmation screen
  followed by POST, never a state-changing GET.

## SQL injection

- PDO with `ATTR_EMULATE_PREPARES => false`.
- All user values are bound parameters.
- Dynamic SQL is limited to fixed column lists and fixed clauses selected by
  the application; request values never become SQL identifiers.
- Search and filter values are length-limited before binding.
- Pagination limits and offsets are integers clamped to safe ranges.
- Explicit column lists replace broad `SELECT *` in category and admin queries.

## Cross-site scripting and content safety

- `e()` wraps `htmlspecialchars(..., ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8')`.
- Every dynamic value in templates is escaped, including attributes and URLs.
- Article bodies are rendered from a deliberately small plain-text format:
  paragraphs, `##` subheadings and `-` lists. HTML is escaped, not interpreted.
- User input is normalised and length-limited by validators.
- Content Security Policy:

  ```text
  default-src 'self'; base-uri 'self'; form-action 'self';
  frame-ancestors 'none'; object-src 'none'; img-src 'self' data:;
  font-src 'self'; style-src 'self' 'unsafe-inline'; script-src 'self'
  ```

  `'unsafe-inline'` remains for Bootstrap-style inline attributes; there are no
  inline event handlers or third-party scripts. Tightening this further is a
  documented follow-up, not a claim of completion.

## Authorization and IDOR

- Admin entry scripts call `Auth::requireAdmin()` before any data access.
- The session administrator is re-read from the database on each request, so a
  disabled account loses access immediately.
- Public article lookups require `status = 'published'` and a due
  `published_at`; drafts return 404.
- Admin edit/delete controllers validate the integer ID and confirm the record
  exists before acting.
- Category deletion is refused in application logic and by the
  `ON DELETE RESTRICT` foreign key when posts still reference it.
- Hidden navigation is never treated as authorization; every action repeats
  the server-side check.

## Input validation

- Server-side validation exists for every form; HTML attributes are only a
  convenience.
- Emails are normalised and validated with `FILTER_VALIDATE_EMAIL`.
- Slugs must match `^[a-z0-9]+(?:-[a-z0-9]+)*$` and be unique.
- Categories, statuses, covers and accents are checked against allowlists.
- Numeric ranges are enforced for reading time and sort order.
- Bilingual fields have minimum and maximum lengths.
- Validation failures return the same page with a focusable summary and
  field-level messages; no invalid data is written.

## Error handling and logging

- `display_errors` and `display_startup_errors` are off.
- Exceptions are logged as JSON with a random reference, class, message, file,
  line and trace.
- Users see a generic error page with the reference; the setup error page uses
  HTTP 503 and does not reveal credentials.
- Login failures, sign-ins, sign-outs, password changes and content changes are
  recorded in `activity_logs`.
- Client IPs are HMAC-SHA-256 hashed with a private pepper before storage; raw
  IP addresses are not written to the audit tables.

## HTTP headers

Sent by `SecurityHeaders::send()`:

- `X-Content-Type-Options: nosniff`
- `X-Frame-Options: DENY`
- `Referrer-Policy: strict-origin-when-cross-origin`
- `Permissions-Policy: camera=(), microphone=(), geolocation=(), payment=()`
- `Cross-Origin-Opener-Policy: same-origin`
- `Content-Security-Policy` as above
- `Strict-Transport-Security` only when HTTPS is detected

## Secrets and deployment

- `config/local.php` is ignored by Git and never placed in `public/`.
- `config/local.example.php` contains placeholders only.
- `tools/setup_database.ps1` reads the MySQL administrator password
  interactively, passes it through a temporary environment variable, and
  writes a random application password and IP pepper.
- The MySQL application account has only `SELECT, INSERT, UPDATE, DELETE` on
  the application schema.
- No API keys, payment keys or external service credentials are used.
- Uploads are not supported, removing the file-upload attack surface.
- `storage/`, `config/`, `database/` and `app/` are outside the public web root
  and contain deny rules for Apache.

## Privacy

- No public accounts, tracking pixels, analytics scripts or third-party
  embeds.
- Fonts, CSS, JavaScript and images are served locally.
- Audit records store hashed IPs and short subject labels, not article bodies
  or passwords.
- Logs may contain exception messages; they are kept outside the web root and
  should be rotated and protected by file permissions.

## Verified evidence

| Check | Result |
| --- | --- |
| PHP syntax across 74 files | Passed on 2026-11-26 |
| Safe rendering of 16 views in Arabic and English | Passed on 2026-11-26 |
| Argon2id available in PHP 8.5.12 | Confirmed |
| Seed password verifies against its Argon2id hash | Confirmed |
| Database integration, login throttling and CSRF against MySQL | Pending: database credentials unavailable |
| Browser keyboard, RTL/LTR and responsive checks | Pending: needs a running database-backed instance |
| Automated security scanner | Not run |

## Known gaps and follow-ups

- No MFA and no self-service account recovery.
- Single administrator; no separation-of-duties beyond the role check.
- CSP still allows inline styles.
- No web-server-level rate limiting or WAF configuration was changed.
- HTTPS/HSTS behaviour is implemented but cannot be verified on the local HTTP
  development URL.
- phpMyAdmin in the current XAMPP installation points at MariaDB on port 3306,
  not the MySQL Community Server on port 3305. Changing it requires an approved
  configuration backup; see [SETUP.md](SETUP.md).
- The 106-item matrix needs a line-by-line review once the database and browser
  environment are available.
