# Skills inventory

## What the archive contains

`Skills/` is a local, read-only library of third-party agent skills. It was
inspected in place; nothing in it was executed, installed, modified, moved or
copied into the application.

| Measure | Value |
| --- | --- |
| Files under `Skills/` | 7,009 |
| `SKILL.md` files | 2,059 (many are duplicates across mirrored repositories) |
| Top-level categories | 12 (`01-ui-ux` … `12-documents-productivity`) plus a `skills/` mirror |
| Package index | `Skills/SKILLS_INDEX.md`, `README_AR.md`, `DOWNLOAD_REPORT.json`, `REDISTRIBUTION_REPORT.md` |

The package is a broad catalogue, not a curated stack for this project. Most
entries target React, Next.js, Node.js, GraphQL/Apollo, Cloudflare Workers,
Redis, PostgreSQL, Prisma, Supabase, Docker or hosted automation connectors.
Those stacks are explicitly forbidden or unused here, so their instructions
were not applied.

### Encoding note

`README_AR.md`, `REDISTRIBUTION_REPORT.md`, several `SKILLS_INDEX.md` lines and
some Chinese-language `SKILL.md` files are stored in a non-UTF-8 encoding.
When read as UTF-8 they show replacement characters. The files were left
untouched; this is a property of the archive, not of the application. The
practical content that could be read (frontmatter, English sections, code
blocks) was still used where relevant.

## Inspection method

1. Listed the category tree and counted `SKILL.md` files.
2. Read the package index, Arabic README and redistribution summary.
3. In each category relevant to the locked stack or the current work, read the
   full `SKILL.md` frontmatter and body sections, plus bundled guidance where
   present.
4. Recorded only guidance that was actually applied or deliberately rejected.
5. Did not run any bundled script, `npx`, package install, formatter or test
   runner from `Skills/`.

The library is large enough that reading every one of 2,059 files would add no
value; the review focused on the categories that could change this codebase:
UI/UX, frontend quality, MySQL, security, testing, workflow and documentation.

## Skills reviewed and how they were used

| Skill | Category | Practical use in this project |
| --- | --- | --- |
| `frontend-design` (Anthropic) | `01-ui-ux` | Used as the design brief for the public interface: a real photographic hero, one restrained accent, a clear primary action, and no generic “cream + serif + clay” or identical-card-grid look. Confirmed the value of the locked `#F3F1E9` / `#193A43` / `#DDA64F` identity instead of inventing a new palette. |
| `ui-ux-pro-max` | `01-ui-ux` | Used as a manual QA checklist: 4.5:1 contrast, 44 px touch targets, visible focus, mobile-first breakpoints, no horizontal overflow, labels and field-level errors. Its search scripts and stack-specific generators were not run. |
| `frontend-design-director` | `01-ui-ux` | Used in Review/Debug-UX mode. Reinforced “existing project conventions win”, semantic HTML, keyboard access and responsive checks before adding any new visual pattern. |
| `ui-styling` | `01-ui-ux` | Reviewed and rejected. It requires shadcn/ui, Radix and Tailwind with a Node build, all outside the locked stack. The project keeps local Bootstrap and hand-written CSS. |
| `webapp-testing` (Anthropic) | `01-ui-ux` | Used for its reconnaissance-then-action testing model. Playwright itself was not executed; HTTP and form flows were driven with `curl.exe` and a temporary PHP/cURL script against an isolated MariaDB instance. |
| `mysql` | `04-databases` | Used as a review lens for InnoDB, `utf8mb4`, explicit indexes, foreign keys and UTC `DATETIME` conventions in `database/02_tables.sql`. The files were imported into an isolated MariaDB 10.11 instance; no generated SQL was used. |
| `codeguard-php` | `05-security` | Used its `php -l` gate and review stance. The actual project check (`php -l` over 81 files, 0 failures) was run directly, not through the bundled tooling. |
| `secure-coding-practices` / OWASP checklist | `05-security` | Used the 14-domain checklist (input validation, output encoding, authentication, sessions, access control, cryptography, errors/logging, data protection, transport, configuration, database, files, memory, general) as the structure for `docs/SECURITY.md`. The document explicitly records unverified items instead of claiming the full 106-item matrix. |
| `verification-before-completion` | `07-workflow-architecture` | Adopted as a working rule: every success statement in `docs/TESTING.md` is tied to a command and observed output; blocked items are labelled blocked. |
| `systematic-debugging` | `07-workflow-architecture` | Used when tracing the 503 setup page to the wrong database host/port, duplicate security headers to `Header always set` in `public/.htaccess`, and CSRF 419 responses being converted to 500 by Apache. Root cause was confirmed with a direct probe before changing code. |
| `project-first-feature-governance` | `07-workflow-architecture` | Used as a guardrail for repository-first changes, no silent scope expansion and evidence-backed status. The full governance document set was not created because this project already has `.memory/` and `docs/`. |
| `skill-creator` (Anthropic) | `07-workflow-architecture` | Used for progressive disclosure, a trigger-focused `description`, and a small `SKILL.md` body when creating `.opencode/skills/project-memory/SKILL.md`. |
| `doc-coauthoring` | `12-documents-productivity` | Used for audience-first documentation and a reader-review pass over `docs/` (clear purpose, no unexplained internal jargon). The interactive three-stage workflow was shortened to fit the delivery deadline. |
| `web-perf` (Cloudflare) | `02-frontend` | Used for principles only: serve assets locally, reserve image dimensions, avoid render-blocking third-party requests. No Lighthouse/DevTools trace was available, so no performance score is claimed. |
| `academy-guide` (Anthropic) | `10-catalogs` | Reviewed and rejected: it is a Claude Academy recommendation skill, unrelated to this application. |
| `playwright`, `cypress`, `jest`, `vitest`, `selenium` | `06-testing` | Reviewed and rejected for this delivery: they require a Node/Python test stack and a running database-backed site. The project uses PHP-native checks and a database-free render smoke test. |
| `docx`, `pdf`, `pptx`, `xlsx` | `12-documents-productivity` | Not used; project documentation is Markdown and the application has no document export feature. |

## Skills deliberately not applied

| Area | Examples | Reason |
| --- | --- | --- |
| React/Next/Vue/Svelte | `react`, `nextjs`, `composition-patterns`, `frontend-design` framework sections | Locked stack is server-rendered PHP with local Bootstrap; no Node build. |
| Node backends and GraphQL | `express`, `fastify`, `nestjs`, `apollo-*`, `graphql-*` | Forbidden stack and no API layer. |
| Alternative databases | PostgreSQL, Redis, MongoDB/Prisma, Supabase, Elasticsearch | Locked database is Oracle MySQL Community Server; adding another store is out of scope. |
| Cloud and containers | Cloudflare Workers, Kubernetes, Docker, Terraform, Ansible | The deployment target is XAMPP on Windows; no container or cloud change was authorised. |
| Hosted connectors | Composio automation skills | They require external accounts, API keys and network calls that the project does not use. |
| Design generation services | Figma/Canva/Zeplin/Mural automations | No paid or external design account; assets are local and licensed. |

## What was not copied

No skill code, templates, colour palettes, fonts or scripts from `Skills/` were
added to the application. The only artefacts derived from the library are
working practices recorded in this document and reflected in the existing
code, tests and documentation. This keeps licensing clear and avoids importing
a stack the project is required to avoid.

## Maintenance

- Treat `Skills/` as an archive. Do not edit it, install from it or commit it.
- If a future change needs a skill, read its `SKILL.md` and licence first, then
  apply only the parts compatible with the locked stack.
- Do not cite a skill as “used” unless its guidance changed a decision, a file
  or a verification step.
- Re-check this inventory when a new category of work is added (for example
  media uploads or a public API), because a previously irrelevant skill may
  become applicable.
