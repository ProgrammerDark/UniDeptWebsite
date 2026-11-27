# FUNAAB Department Website

## Requirements
- PHP 8.1 or newer with PDO MySQL
- MySQL or MariaDB
- A local PHP server (XAMPP, Laragon, or `php -S`)

## Setup
1. Import `database.sql` in phpMyAdmin or MySQL.
2. Update the database values in `config.php` or set `DB_HOST`, `DB_NAME`, `DB_USER`, and `DB_PASS` environment variables.
3. Start PHP from this folder:
   `php -S localhost:8000`
4. Open `http://localhost:8000`.

The student registration and contact forms use MySQL and server-side validation. Without a configured database, a visible setup warning is shown and no registration is accepted.
