# Database

## Engine and conventions

- Oracle MySQL Community Server 8.0 or later.
- InnoDB for every table.
- `utf8mb4` with `utf8mb4_0900_ai_ci` collation.
- All `DATETIME` values are stored in UTC. The application sets
  `time_zone = '+00:00'` on every connection and converts to
  `Africa/Cairo` only for display.
- Identifiers are `BIGINT UNSIGNED`; slugs are unique and limited to lowercase
  Latin letters, digits and hyphens.
- Schema changes are applied as reviewed SQL. `database/schema.sql` is
  idempotent for table creation and never drops existing objects.

## Tables

### `admins`

Administrator and invited-teacher accounts, including their authentication and
account state.

| Column | Type | Notes |
| --- | --- | --- |
| `id` | BIGINT UNSIGNED | Primary key |
| `name` | VARCHAR(120) | Display name |
| `email` | VARCHAR(190) | Unique (`uq_admins_email`) |
| `password_hash` | VARCHAR(255) | Argon2id hash |
| `role` | ENUM('super_admin','teacher') | Current administration routes require `super_admin` |
| `status` | ENUM('active','disabled') | Disabled accounts cannot authenticate |
| `must_change_password` | TINYINT(1) | Checked in `chk_admins_must_change`; forces the password page |
| `last_login_at` | DATETIME NULL | UTC |
| `created_at`, `updated_at` | DATETIME | UTC, maintained by MySQL |

### `teacher_invitations`

Short-lived invitations created by a super administrator. The raw activation
token is shown once; only its SHA-256 hash is stored.

| Column | Type | Notes |
| --- | --- | --- |
| `id` | BIGINT UNSIGNED | Primary key |
| `email` | VARCHAR(190) | Intended account email |
| `subject`, `grade_label` | VARCHAR(120) | Invitation context |
| `token_hash` | CHAR(64) | Unique SHA-256 token hash |
| `expires_at` | DATETIME | UTC; invitations expire after one hour |
| `accepted_at` | DATETIME NULL | UTC; set when the invitation is accepted |
| `created_by` | BIGINT UNSIGNED | FK to the inviting administrator |
| `created_at` | DATETIME | UTC |

### `categories`

Editorial paths shown on the public site and used to group posts.

| Column | Type | Notes |
| --- | --- | --- |
| `id` | BIGINT UNSIGNED | Primary key |
| `name_ar`, `name_en` | VARCHAR(120) | Required bilingual names |
| `slug` | VARCHAR(140) | Unique (`uq_categories_slug`) |
| `description_ar`, `description_en` | VARCHAR(500) NULL | Optional summaries |
| `accent` | ENUM('gold','teal','sage') | Presentation choice |
| `status` | ENUM('active','hidden') | Hidden categories are excluded from public lists |
| `sort_order` | SMALLINT UNSIGNED | `chk_categories_sort` limits to 999 |
| `created_at`, `updated_at` | DATETIME | UTC |

Index: `idx_categories_status_sort (status, sort_order)` supports the public
ordering query.

### `posts`

Bilingual articles with publication state.

| Column | Type | Notes |
| --- | --- | --- |
| `id` | BIGINT UNSIGNED | Primary key |
| `category_id` | BIGINT UNSIGNED | FK to `categories.id` |
| `title_ar`, `title_en` | VARCHAR(200) | Required |
| `slug` | VARCHAR(180) | Unique (`uq_posts_slug`) |
| `excerpt_ar`, `excerpt_en` | VARCHAR(500) | Required summaries |
| `body_ar`, `body_en` | MEDIUMTEXT | Required article bodies; rendered from a restricted Markdown subset |
| `cover_key` | VARCHAR(40) | Must exist in `config/media.php` |
| `cover_image` | VARCHAR(2048) NULL | Optional HTTPS image URL or local uploaded-image path |
| `reading_minutes` | TINYINT UNSIGNED | `chk_posts_reading` enforces 1–60 |
| `status` | ENUM('published','draft') | Publication state |
| `is_featured` | TINYINT(1) | `chk_posts_featured` enforces 0/1 |
| `published_at` | DATETIME NULL | UTC; enforced by `chk_posts_published` |
| `created_at`, `updated_at` | DATETIME | UTC |

Constraints and indexes:

- `fk_posts_category` — `ON UPDATE CASCADE`, `ON DELETE RESTRICT`. The
  application also checks the post count before offering deletion.
- `chk_posts_published` — a published post must have `published_at`; a draft
  must not.
- `idx_posts_public (status, published_at)` — public archive and home queries.
- `idx_posts_category (category_id, status, published_at)` — category filters.
- `idx_posts_featured (is_featured, status, published_at)` — featured article.

### `activity_logs`

Audit trail for sign-in, sign-out, password changes and content changes.

| Column | Type | Notes |
| --- | --- | --- |
| `id` | BIGINT UNSIGNED | Primary key |
| `admin_id` | BIGINT UNSIGNED NULL | FK to `admins.id`, `ON DELETE SET NULL` |
| `action` | VARCHAR(60) | Stable action key such as `post.updated` |
| `subject` | VARCHAR(200) NULL | Short human-readable subject |
| `ip_hash` | CHAR(64) | HMAC-SHA-256 of the client IP with `ip_pepper`; raw IPs are not stored |
| `created_at` | DATETIME | UTC |

Indexes: `idx_activity_created (created_at)` and
`idx_activity_admin (admin_id)`.

### `login_attempts`

Short-lived throttling data for sign-in.

| Column | Type | Notes |
| --- | --- | --- |
| `id` | BIGINT UNSIGNED | Primary key |
| `email` | VARCHAR(190) | Normalised email |
| `ip_hash` | CHAR(64) | Same privacy-preserving hash as activity logs |
| `succeeded` | TINYINT(1) | `chk_login_succeeded` enforces 0/1 |
| `attempted_at` | DATETIME | UTC |

Indexes: `idx_login_email_time (email, attempted_at)` and
`idx_login_ip_time (ip_hash, attempted_at)`.

## Relationships

```text
admins 1 ──── * activity_logs        (admin_id, ON DELETE SET NULL)
admins 1 ──── * teacher_invitations  (created_by, ON DELETE RESTRICT)
categories 1 ──── * posts            (category_id, ON DELETE RESTRICT)
```

`login_attempts` is intentionally independent of `admins` so failed attempts
for unknown emails can still be throttled.

## Seed data

`database/seed.sql` is idempotent and never overwrites editorial changes:

- One initial administrator. Obtain its credentials from the project
  maintainer through a private channel and replace the initial password before
  using a shared or deployed environment. Do not publish the password in
  documentation.
- Four active categories: Programming, Mathematics, Languages and Study
  Skills.
- Six bilingual posts: five published and one draft. The content demonstrates
  paragraphs, headings and lists in both languages.

The seed uses `INSERT ... ON DUPLICATE KEY UPDATE` for the administrator and
`INSERT IGNORE` for content. Rerunning it does not replace edited articles or
reset an existing account's password.

## Setup and privileges

`tools/setup_database.ps1`:

1. Imports `schema.sql` and `seed.sql` as the MySQL administrator.
2. Creates `slh_app` for `localhost` and `127.0.0.1` with
   `caching_sha2_password`.
3. Grants only `SELECT, INSERT, UPDATE, DELETE` on the application database.
4. Writes `config/local.php` with a random application password and
   `ip_pepper`, then verifies the account can read the seeded posts.

The application account has no `CREATE`, `DROP`, `ALTER` or `GRANT`
privileges. Runtime code never needs them.

To import manually:

```powershell
& 'C:\Program Files\MySQL\MySQL Server 8.0\bin\mysql.exe' `
  --host=127.0.0.1 --port=3305 --user=root -p `
  --default-character-set=utf8mb4 < database/schema.sql

& 'C:\Program Files\MySQL\MySQL Server 8.0\bin\mysql.exe' `
  --host=127.0.0.1 --port=3305 --user=root -p `
  --default-character-set=utf8mb4 < database/seed.sql
```

Then create `slh_app` with the grants shown above and write
`config/local.php` from `config/local.example.php`.

## Test database

Integration tests may use `student_learning_hub_test`. Create it with the same
schema, grant `slh_app` access, and never point automated tests at production
content. Database integration tests are blocked in the current environment
until MySQL administrator credentials are supplied; see
[TESTING.md](TESTING.md).

## Backup and restore

Use `mysqldump` with `--single-transaction --routines --triggers` and store
the archive outside `public/`. Restore into an empty schema, then re-run the
verification queries below. Never commit dumps to Git.

## Verification queries

```sql
SELECT COUNT(*) FROM information_schema.tables
 WHERE table_schema = 'student_learning_hub'
   AND table_name IN (
       'admins','teacher_invitations','categories','posts','activity_logs','login_attempts'
   );

SELECT status, COUNT(*) FROM posts GROUP BY status;

SELECT COUNT(*) FROM posts p
 LEFT JOIN categories c ON c.id = p.category_id
 WHERE c.id IS NULL;
```

Expected: six tables, five published and one draft post, and zero orphaned
posts.
