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
| Password-change gate | When `must_change_password` is enabled, admin pages redirect to the password page |
| Password strength | At least 12 characters, including a letter and a number; maximum 200 |
| Sign-out | POST + CSRF only; session data and cookie are destroyed |
| Roles | Current administration routes require `super_admin`, checked server-side |

Super administrators can issue teacher invitations. Activation links contain
random tokens whose hashes are stored in the database, and expire after one
hour. Teacher-specific administration permissions are not implemented;
invited teacher accounts do not gain access to the current super-admin routes.

There is no public registration, password-reset email flow or MFA. Account
recovery is an administrative database operation and is not exposed in the
interface.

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
- `verify_csrf()` uses `hash_equals()` and aborts with a 422 page when the token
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
  frame-ancestors 'none'; object-src 'none'; img-src 'self' data: https:;
  font-src 'self'; style-src 'self' 'unsafe-inline'; script-src 'self'
  ```

  `'unsafe-inline'` remains for inline styles; there are no inline event
  handlers or third-party scripts. HTTPS images are permitted for optional
  remote article covers. Tightening the policy further is a follow-up, not a
  claim of completion.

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

- `config/database.php` is the single database configuration file and is not
  web-accessible because `config/` is denied by Apache.
- The local XAMPP default (`root` with an empty password) is for development
  only. Production must use a dedicated database user with a strong password
  and only `SELECT, INSERT, UPDATE, DELETE` permissions.
- The initial administrator password is written in `README.md` for local setup
  and must be changed at first sign-in; the account is seeded with
  `must_change_password = 1`.
- The former least-privilege `slh_app` account is not used by this XAMPP
  setup; production should create a dedicated account with limited rights.
- No API keys, payment keys or external service credentials are used.
- Article cover uploads accept JPEG, PNG and WebP based on server-detected
  MIME type, are capped at 4 MB and are stored under a random server-generated
  name in `public/uploads/covers/`.
- External covers must use an HTTPS URL. The Content Security Policy permits
  HTTPS images for this feature; remote hosts can still observe image requests.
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
| PHP syntax across 81 files | Passed on 2026-11-27 |
| Safe rendering of 16 views in Arabic and English | Passed on 2026-11-27 |
| Static translations, icons and asset references | Passed on 2026-11-27 |
| SQL import, login, CSRF and CRUD against isolated MariaDB 10.11 | Passed on 2026-11-27 (49 HTTP checks) |
| Five-attempt login throttle threshold | Not exercised |
| Browser keyboard, RTL/LTR and responsive checks | Not run in the latest verification |
| Automated security scanner | Not run |

## Known gaps and follow-ups

- No MFA and no self-service account recovery.
- Teacher-specific access controls and administration screens are not
  implemented; current administration routes are restricted to
  `super_admin`.
- CSP still allows inline styles and HTTPS-hosted images.
- No web-server-level rate limiting or WAF configuration was changed.
- HTTPS/HSTS behaviour is implemented but cannot be verified on the local HTTP
  development URL.
- phpMyAdmin and the application both use the XAMPP MariaDB instance on port
  3306 by default; see [SETUP.md](SETUP.md).
- The 106-item matrix needs a line-by-line review once the database and browser
  environment are available.
