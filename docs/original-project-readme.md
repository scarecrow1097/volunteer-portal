# Volunteer Opportunity Registration System

Web Programming 3 - Assignment 2. Extends the Assignment 1 portal in Laravel 10.

## Requirements

- PHP 8.3, Composer 2, and PHP's PDO SQLite / SQLite3 extensions.
- Internet for dependency installation and Bootstrap from its CDN.
- Laravel Herd is optional. No npm install or asset build is needed.

## Setup (Windows PowerShell)

Open a terminal in the `volunteer-portal` folder containing `artisan`.
For a new extracted copy:

```powershell
Copy-Item .env.example .env
composer install
php artisan key:generate
php artisan config:clear
php artisan view:clear
```

The supplied `.env.example` selects SQLite and enables foreign keys. It omits
`DB_DATABASE` so the existing configuration uses this project's own
`database/database.sqlite`, without a computer-specific absolute path.
The ZIP includes the migrated database. If the file is absent, create it:

```powershell
if (-not (Test-Path database/database.sqlite)) {
    New-Item -ItemType File -Path database/database.sqlite
}
php artisan migrate
php artisan migrate:status
php artisan serve
```

Visit http://127.0.0.1:8000. With Herd serving the folder, use
http://volunteer-portal.test instead; Artisan's server is then unnecessary.
Do not overwrite an existing configured `.env` or regenerate its key just to restart.
Use `composer install` to restore the locked dependency versions.

## What the project does

- Preserves the original homepage, About, Contact, opportunity list and details.
- Adds named GET/POST registration routes at `/opportunities/{id}/register`.
- Uses `Volunteer\RegistrationController`, the existing opportunity array,
  a shared Blade layout, and a reusable input component.
- Submits volunteer name, email, opportunity ID and optional notes with `@csrf`.
- Shows submitted data with `dd()`. Registrations are not inserted into the database;
  authentication and Eloquent persistence are outside this assignment's scope.
- Includes five migrations for two tables, notes alteration, column removal and renaming.

## Quick checks

1. Open `/opportunities/2` and click Register. Food Parcel Packing is preselected.
2. Enter a name and email, optionally add notes, and submit.
3. Confirm the dump contains `email` and the same address in `email_received`.
4. Run `php artisan route:list --path=opportunities` to inspect the routes.
5. Run `php artisan migrate:status`; all migrations should show Ran.
6. Open `database/database.sqlite` in DB Browser for SQLite to inspect the tables.

`opportunities` ends with `opportunity_title` and without `internal_label`.
`volunteer_registrations.notes` is declared as nullable longText in the alteration
migration; SQLite represents it as TEXT. Website titles still use the original
array key `title`, independently of the database schema.

## Submission contents

The outer folder includes the PDF report and screenshots. This project folder
includes the source, database, `.env.example`, Composer lockfile and AI disclosure.
`vendor`, `node_modules`, `.env`, session files, logs and generated caches are excluded.
