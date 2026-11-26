# Features

## Public site

### Home (`public/index.php`)

- Photographic hero with a clear entry point to the article archive.
- Four learning paths built from active categories.
- Featured article and latest published articles.
- Quick links into the archive; no invented statistics or empty filler.
- Arabic RTL by default, English LTR available from every page.

### Article archive (`public/posts.php`)

- Lists due, published articles in reverse chronological order.
- Keyword search across Arabic and English titles, excerpts and bodies.
- Category filter by slug, validated against active categories.
- Six articles per page with accessible pagination.
- Empty states distinguish “nothing published yet” from “no results for this
  filter”.
- Filter values are length-limited and bound in SQL; page numbers are clamped
  to the real page count.

### Article (`public/post.php?id=…`)

- Only published articles whose `published_at` is due are visible.
- Shows category, publication date in `Africa/Cairo`, and reading time.
- Renders a deliberately small plain-text subset: blank-line paragraphs,
  `##` subheadings and `-` list items. All content is escaped; raw HTML,
  emphasis markup and links are shown as text rather than interpreted.
- Shows related articles from the same category.
- Invalid or unpublished IDs return a 404 page rather than leaking content.

### About (`public/about.php`)

- Editorial purpose, what the hub offers and a closing invitation to read.
- No build, tooling or development-status text in the interface.

### Language switching

- `?lang=ar` or `?lang=en` is validated against configured locales.
- The choice is stored in the session and the query parameter is removed with
  a 303 redirect, so links stay clean.
- `<html lang>` and `dir` change with the locale; form fields keep their own
  language and direction where relevant.

## Authentication

### Sign in (`public/login.php`)

- Email and password are required, length-limited and validated on the server.
- Argon2id verification; unknown accounts are checked against a dummy hash to
  reduce timing differences.
- Five failed attempts in 15 minutes trigger a 15-minute lockout for the email
  and hashed IP.
- Successful sign-in regenerates the session ID and rotates the CSRF token.
- Already-authenticated users are sent to the dashboard.

### Forced initial-password change

- The seeded account has `must_change_password = 1`.
- `Auth::requireAdmin()` redirects every admin page except the password page to
  `admin/password.php` until the password is changed.
- The new password must be at least 12 characters, contain a letter and a
  number, differ from the current password, and match its confirmation.
- Updating the password clears the flag, regenerates the session and writes an
  audit entry.

### Sign out (`public/logout.php`)

- POST only with a CSRF token.
- Records the sign-out, clears the session and cookie, and returns to the
  public site.

## Administration

All admin screens require an authenticated, active administrator. Destructive
actions additionally require the `super_admin` role. The interface never
substitutes for these server checks.

### Dashboard (`admin/index.php`)

- Published, draft and category totals.
- Five most recent posts with edit links.
- Seven most recent activity entries.
- Quick actions for a new post or category.

### Posts (`admin/posts.php`)

- Search, status filter and category filter.
- Ten posts per page, newest first.
- Row actions: edit, view a published article, delete.
- Total count and empty state.

### Create/edit post (`admin/post-create.php`, `admin/post-edit.php`)

- Bilingual title, excerpt and body.
- Category selected from existing categories; publishing is blocked when no
  category exists.
- Cover selected from the licensed allowlist in `config/media.php`.
- Reading time from 1 to 60 minutes.
- Status `draft` or `published`; publishing sets `published_at` in UTC, while
  returning to draft clears it.
- Optional featured flag.
- Slug is generated from the English title when left empty; uniqueness and
  format are validated.
- A category link such as `post-create.php?category=programming` preselects the
  matching category by slug.
- Validation errors are shown in a focusable summary and beside each field.

### Delete post (`admin/post-delete.php`)

- GET shows a confirmation screen with the article identity.
- POST verifies CSRF, deletes the row and writes an audit entry.
- Only the `super_admin` role can perform the deletion.

### Categories (`admin/categories.php`)

- Lists bilingual names, slug, post count, visibility and ordering.
- Post count links to the filtered post list.
- Actions: edit, and delete when the category has no posts.
- Categories with posts show a locked action with an explanation instead of a
  broken delete link.

### Create/edit category (`admin/category-create.php`, `admin/category-edit.php`)

- Bilingual names, optional bilingual descriptions, slug, accent, visibility
  and sort order (0–999).
- Slug is generated from the English name when empty; format and uniqueness
  are validated, excluding the category being edited.
- Shared form partial keeps create and edit markup consistent.
- Successful writes redirect with a flash message and an audit entry.

### Delete category (`admin/category-delete.php`)

- GET shows a confirmation screen.
- POST verifies CSRF and re-checks that no posts reference the category before
  deleting.
- Database `ON DELETE RESTRICT` provides a second layer of protection.

### Password (`admin/password.php`)

- Current password, new password and confirmation.
- Same strength rules as the forced first change.
- Session ID and CSRF token are rotated after a successful change.

## Shared interface behaviour

- Flash messages are announced with `aria-live`; error summaries receive focus
  for keyboard and screen-reader users.
- Skip links target the main content region.
- Forms use explicit labels, `autocomplete` hints, `aria-invalid` and
  described-by relationships for errors.
- The navigation collapses on small screens with Bootstrap’s accessible
  toggle.
- Focus styles remain visible; reduced-motion preferences disable transitions.
- Images reserve width and height or aspect ratio to avoid layout shift.
- Every button and link performs a real action; disabled destructive actions
  explain why they are unavailable.

## Current limits

- One administrator account; no user registration, roles editor or MFA.
- No media uploads; covers are fixed local images.
- No comments, newsletters or public accounts.
- Article bodies support paragraphs, `##` subheadings and `-` lists only.
- A post can be given a future `published_at` in the database, but the admin
  form always publishes immediately; there is no scheduling interface.
- No automated database integration suite yet; current evidence is listed in
  [TESTING.md](TESTING.md).
