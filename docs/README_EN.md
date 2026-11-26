<div align="center">

# Student Learning Hub

**A bilingual academic space for reading and learning**

An Arabic-English learning platform with a focused content-management area.

[العربية](../README.md) · [Setup](SETUP.md) · [Features](FEATURES.md)

![PHP 8.5+](https://img.shields.io/badge/PHP-8.5%2B-777BB4?logo=php&logoColor=white)
![MySQL 8+](https://img.shields.io/badge/MySQL-8.0%2B-4479A1?logo=mysql&logoColor=white)
![Arabic and English](https://img.shields.io/badge/languages-Arabic%20%7C%20English-138A72)
![Bootstrap 5](https://img.shields.io/badge/Bootstrap-5.3-7952B3?logo=bootstrap&logoColor=white)

</div>

<p align="center">
  <img src="../public/assets/img/hero.jpg" alt="A calm space for reading and learning" width="100%">
</p>

## Overview

Student Learning Hub is a server-rendered web application for publishing
educational articles in Arabic and English. Its responsive reading experience
supports both right-to-left and left-to-right layouts, alongside an
administration area for managing posts and categories.

The application uses plain PHP, MySQL, locally hosted Bootstrap and vanilla
JavaScript. It has no PHP framework, Composer dependencies or Node.js build
step.

## Highlights

- **Bilingual reading:** Arabic by default, with English available throughout
  the interface.
- **Discoverable articles:** Search, category filters, pagination, featured
  content, article pages and reading-time estimates.
- **Editorial tools:** Create, edit, publish or draft posts; manage category
  visibility and ordering.
- **Article covers:** Choose a local image, provide an HTTPS image URL, or
  upload a JPEG, PNG or WebP image up to 4 MB.
- **Teacher invitations:** Administrators can create activation links that
  expire after one hour. Teacher administration permissions are limited in
  the current release.
- **Security controls:** Password hashing, PDO prepared statements, CSRF
  tokens, login throttling and an administrative activity log.
- **Responsive interface:** Layouts adapt to small screens and both writing
  directions.

## Requirements

| Component | Requirement |
| --- | --- |
| PHP | 8.5 or later |
| PHP extensions | `pdo_mysql`, `openssl`, `fileinfo`, `mbstring`, `json`, `session` |
| Database | MySQL 8.0 or later |
| Web server | Apache; the project is configured for local XAMPP use |

Configure `public/` as the web document root for deployment. A root-level
`index.php` is also provided as a convenient entry point for local development.

## Quick start

1. Place the project in your web server's document tree.
2. Start MySQL and confirm the database port used by the setup script
   (default: `3305`).
3. From PowerShell at the project root, run:

   ```powershell
   powershell -ExecutionPolicy Bypass -File .\tools\setup_database.ps1
   ```

   The setup prompts for the MySQL administrator password and creates a local
   configuration file that Git ignores. Never share the password or setup
   output, and do not commit `config/local.php`.

4. Start Apache and open the local project URL. See the [setup guide](SETUP.md)
   for manual configuration and verification.

The seed includes an initial administrator account. Obtain its credentials
through a private channel from the project maintainer and change the password
immediately before using a shared or deployed environment. Do not publish
default credentials in issues, screenshots or public files.

## Checks

From the project root, run PHP syntax checks and the view smoke test:

```powershell
php -l path\to\file.php
php tools/render_smoke_test.php
```

See the [testing guide](TESTING.md) for recorded results and known limitations.
Database tests require a configured MySQL instance.

## Repository layout

```text
app/       Application services and feature modules
config/    Shared defaults and Git-ignored local configuration
database/  MySQL schema and sample content
docs/      Setup, feature, security and testing guides
public/    Web pages, static assets and uploaded cover images
storage/   Runtime logs and session files
tools/     Database setup and project checks
```

## Documentation

| Guide | Description |
| --- | --- |
| [Setup](SETUP.md) | Environment, database installation and verification |
| [Features](FEATURES.md) | Public reading and administration workflows |
| [Architecture](ARCHITECTURE.md) | Application structure and request lifecycle |
| [Database](DATABASE.md) | Tables, relationships and MySQL setup |
| [Security](SECURITY.md) | Current controls and items that still need verification |
| [Testing](TESTING.md) | Test evidence and outstanding checks |
| [Asset credits](ASSETS_AND_IMAGE_CREDITS.md) | Licences and asset sources |

## Security and privacy

Keep credentials, database backups and user data outside `public/`. Use
`config/local.php` for local secrets and review the [security guide](SECURITY.md)
before deployment.

## Assets and licences

Fonts, photographs and Bootstrap are served locally. Their sources and licence
details are documented in the [asset credits guide](ASSETS_AND_IMAGE_CREDITS.md).
