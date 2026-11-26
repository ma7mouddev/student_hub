# Setup Guide

Use this guide to prepare a local Student Learning Hub installation. The
automated setup is recommended; the manual path is provided for environments
where the script cannot be used.

## Target environment

| Component | Version / location |
| --- | --- |
| Project root | `C:\xampp\htdocs\Student_Learning_Hub` |
| XAMPP | Apache 2.4.65, PHP 8.5.12 |
| MySQL Community Server | 8.0.45, service `MySQL80`, port `3305` |
| MySQL client | `C:\Program Files\MySQL\MySQL Server 8.0\bin\mysql.exe` |
| phpMyAdmin | 5.2.3, currently configured for MariaDB on port 3306 |
| Application URL | `http://localhost/Student_Learning_Hub/` |

The application database is `student_learning_hub`. The least-privilege
runtime account is `slh_app`. A separate `student_learning_hub_test` database is
reserved for integration tests.

Do not change PHP, MySQL, Apache, service ports or phpMyAdmin configuration as
part of a normal application install. If the local environment differs, adjust
the documented values deliberately and record the change.

## 1. Place the files

The web root must be `public/`. The application never exposes `app/`,
`config/`, `database/`, `storage/` or `tools/`.

```text
C:\xampp\htdocs\Student_Learning_Hub\
├─ app\
├─ config\
├─ database\
├─ docs\
├─ public\
├─ storage\
├─ tools\
├─ README.md
└─ .gitignore
```

The `Skills` archive is planning-only and must not be deployed or committed.
The former handoff archive was removed from the workspace; its application
files were copied into the structure above and its planning documents were
never part of the deliverable.

## 2. Start the services

1. Start Apache from the XAMPP Control Panel.
2. Confirm the MySQL Community Server service is running on port 3305:

   ```powershell
   Get-Service MySQL80
   Test-NetConnection 127.0.0.1 -Port 3305
   ```

3. Open `http://localhost/Student_Learning_Hub/`. Before configuration, the
   expected response is the setup page with HTTP 503. The `/public/` URL also
   works when Apache serves the project from its parent directory.

## 3. Automated database setup

From the project root:

```powershell
powershell -ExecutionPolicy Bypass -File tools/setup_database.ps1
```

The script:

- Verifies the MySQL client and SQL files exist.
- Reads the MySQL administrator password interactively. It is passed through a
  temporary `MYSQL_PWD` environment variable, never as a command argument.
- Imports `database/schema.sql` and `database/seed.sql`.
- Creates `slh_app` for `localhost` and `127.0.0.1` with only
  `SELECT, INSERT, UPDATE, DELETE` on the application schema.
- Generates a random application password and IP pepper, writes
  `config/local.php`, and verifies that the account can read the seeded posts.

Options:

```text
-MysqlClient <path>   Override the MySQL client path
-RootHost <host>      Override the administrator host
-Port <port>          Default 3305
-Force                Back up an existing config/local.php and replace it
```

If `config/local.php` already exists, the script stops unless `-Force` is given.
With `-Force`, it writes a timestamped backup beside the original.

## 4. Manual database setup

Use this path only if the script cannot be used.

1. Import the schema and seed with the MySQL Community client:

   ```powershell
   & 'C:\Program Files\MySQL\MySQL Server 8.0\bin\mysql.exe' `
     --host=127.0.0.1 --port=3305 --user=root -p `
     --default-character-set=utf8mb4 < database/schema.sql

   & 'C:\Program Files\MySQL\MySQL Server 8.0\bin\mysql.exe' `
     --host=127.0.0.1 --port=3305 --user=root -p `
     --default-character-set=utf8mb4 < database/seed.sql
   ```

2. Create the runtime account. Replace the password with a strong random
   value; do not reuse the administrator password:

   ```sql
   CREATE USER 'slh_app'@'127.0.0.1'
     IDENTIFIED WITH caching_sha2_password BY 'REPLACE_WITH_STRONG_PASSWORD';
   GRANT SELECT, INSERT, UPDATE, DELETE
     ON student_learning_hub.* TO 'slh_app'@'127.0.0.1';
   FLUSH PRIVILEGES;
   ```

   Repeat for `'slh_app'@'localhost'` if the application connects through that
   host name.

3. Copy `config/local.example.php` to `config/local.php`, then replace:

   - `database.password` with the application password.
   - `security.ip_pepper` with 64 random hexadecimal characters, for example
     the output of:

     ```powershell
     $bytes = New-Object byte[] 32
     [System.Security.Cryptography.RandomNumberGenerator]::Create().GetBytes($bytes)
     ($bytes | ForEach-Object { $_.ToString('x2') }) -join ''
     ```

4. Never commit `config/local.php`. It is already listed in `.gitignore`.

## 5. First sign-in

The seed creates an initial administrator account. Obtain its sign-in details
from the project maintainer through a private channel; do not copy credentials
into this guide, tickets, screenshots or other public files.

Before using a shared or deployed environment, sign in and replace the initial
password with a unique, strong password. Confirm the new credentials work, then
remove any temporary notes containing the initial password. The seed data
remains in `database/seed.sql` for reproducible local installs.

## 6. File permissions and protection

- Apache must be able to read the project and write to `storage/logs`,
  `storage/sessions` and `storage/cache`.
- `storage/`, `config/`, `database/` and `app/` must not be directly reachable.
  Their `.htaccess` files deny access, but placing the project outside the web
  root or using a virtual host with `DocumentRoot ...\public` is stronger.
- Do not place database dumps, backups, `.env` files or student documents in
  `public/`.
- Keep `config/local.php` out of version control and out of shared archives.

## 7. phpMyAdmin

The installed phpMyAdmin 5.2.3 points at MariaDB 10.11.16 on port 3306. The
application uses MySQL Community Server on port 3305. phpMyAdmin is therefore
not a reliable view of the application database until its configuration is
changed.

Changing phpMyAdmin requires:

1. A backup of `C:\xampp\phpMyAdmin\config.inc.php`.
2. Explicit approval to edit the environment configuration.
3. A documented change of host/port (and authentication settings if needed).
4. A restart of Apache and a verified connection to `student_learning_hub`.

Until then, use the MySQL CLI with `--port=3305` for verification. Do not edit
the XAMPP MariaDB service or ports to “fix” this.

## 8. Troubleshooting

| Symptom | Likely cause | Action |
| --- | --- | --- |
| 503 setup page | `config/local.php` missing or database credentials wrong | Run the setup script or review the local config |
| `Access denied` for `slh_app` | Wrong password/host or account not created | Re-run the setup script or recreate the account |
| `Access denied` for `root` | Local administrator password unknown | Ask the owner; do not guess or reset |
| CSS or fonts missing | Wrong project path or Apache not running | Check the URL includes `/Student_Learning_Hub/public/`; confirm assets return 200 |
| Login throttle never clears | Lockout window not elapsed | Wait 15 minutes; do not delete audit data to bypass it |
| Arabic text renders left-to-right | Locale or `dir` attribute wrong | Check `?lang=ar` and the `<html dir>` attribute |
| Error reference shown | Exception logged with that reference | Search `storage/logs/php-error.log` for the reference |

## 9. Verification checklist

- [ ] Apache serves the application URL.
- [ ] CSS, JavaScript, fonts and images return 200.
- [ ] `config/local.php` exists and is ignored by Git.
- [ ] Six application tables exist in `student_learning_hub`.
- [ ] Five published posts and one draft are present.
- [ ] The seeded administrator can sign in and the initial password has been
      changed.
- [ ] A new category and post can be created, edited and deleted.
- [ ] A teacher invitation can be created and activated using its expiring
      link.
- [ ] Article cover selection, HTTPS URL and image upload have been checked.
- [ ] Public pages hide drafts and reflect category visibility.
- [ ] Arabic and English switch cleanly with correct direction.
- [ ] The site works at 360 px, 768 px and desktop widths.

Record actual results in [TESTING.md](TESTING.md).
