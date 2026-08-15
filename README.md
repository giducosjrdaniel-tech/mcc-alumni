# MCC Alumni Tracker — Laravel 12

A full rewrite of the original native-PHP application (the `admin/`, `userpage/`
and root `*.php` files in the parent directory) onto Laravel 12 / PHP 8.2.

Every feature of the original is present: the public site, the alumni portal
with its social features, and the AdminLTE console with CRUD, trash, reporting
and the audit log.

---

## Quick start

```bash
cd laravel-app

composer install
cp .env.example .env          # already provided as .env
php artisan key:generate

# Create the database, then:
php artisan migrate --seed    # schema + admin account + reference data
php artisan db:seed --class=DemoSeeder   # optional sample content
php artisan storage:link      # makes uploads reachable from the web

php artisan serve
```

Open <http://127.0.0.1:8000>.

| Area | URL | Credentials |
|---|---|---|
| Public site | `/` | — |
| Alumni portal | `/login` | `test.alumni@example.com` / `password123` (DemoSeeder) |
| Admin console | `/admin/login` | `admin` / `admin123` (change immediately) |

The admin username and password come from `ADMIN_DEFAULT_USER` /
`ADMIN_DEFAULT_PASSWORD` in `.env`.

### Requirements

PHP 8.2+ with `pdo_mysql`, `mbstring`, `openssl`, `fileinfo`, `gd` and `zip`,
plus MySQL or MariaDB. On XAMPP, `gd` and `zip` are commented out in
`php/php.ini` by default and must be enabled.

---

## What the application does

### Public site
Landing page with statistics, news, events and job listings; about page;
program list; news / event / job / gallery browsing; a searchable directory of
verified alumni; and a contact form that feeds the admin inbox.

### Alumni portal (`/portal`)
Feed of announcements and invited events, threaded comments with heart
reactions on news, events, jobs and forum posts, a discussion forum, direct
messaging, in-app notifications, photo galleries, tracer surveys, job
applications, event RSVPs and profile management with avatar and cover photos.

### Admin console (`/admin`)
Dashboard with charts, alumni management with CSV import/export and printing,
employment tracking, news / event / job / gallery CRUD, a survey builder with
per-question result charts, taxonomy management, mobile app build publishing,
trash with restore, the contact inbox, an audit log with IP blocking, and the
reporting centre.

---

## How the original maps onto this

The old code stored data through `includes/mysqlRDB.php`, a wrapper that mimics
Firebase's key/value API on top of MySQL. Table and column names here match the
originals (`alumni`, `event`, `job`, `news`, `survey_set`, `courCode`,
`batch_yrs`, `work_status`, …) so an existing database keeps working.

Three things were deliberately changed:

**Trash uses soft deletes.** The original copied rows into six mirror tables
(`deleted_alumni`, `deleted_news`, …) and copied them back to restore. Laravel's
`SoftDeletes` gives identical archive / restore / purge behaviour from a single
`deleted_at` column, so those six tables are gone and one `TrashController`
replaces roughly thirty per-entity scripts.

**Threaded replies are rows, not nesting.** The original wrote replies to the
path `news_comments/{id}/replies`. Here a reply is a row on the same table with
`parent_id` set.

**The `token_url` scheme is gone.** Admin pages used to be guarded by a rotating
token in the query string, which leaked into browser history and referrer
headers. Laravel's session guard plus CSRF tokens cover the same threat properly.

The `applicant` table, which the original wrote to with raw `mysqli` in
`userpage/insert_applicant.php`, is now an Eloquent model.

---

## Layout

```
app/
  Http/Controllers/
    Admin/          dashboard, CRUD, trash, reports, logs, inbox, profile
    Auth/           alumni sign-in, account claiming, verification, reset
    Portal/         feed, content, comments, forum, surveys, messages, profile
    PublicSiteController.php
  Http/Middleware/  BlockBannedIps, EnsureAdminUnlocked, TrackVisitor
  Models/           26 Eloquent models (Comment is an abstract base for four)
  Mail/             verification and password-reset mailables
  Support/          Upload, Commentables
database/
  migrations/       5 domain migrations + framework tables
  seeders/          DatabaseSeeder (admin + reference data), DemoSeeder
resources/views/
  layouts/          admin (AdminLTE), public, portal, auth
  admin/ portal/ public/ auth/ emails/
public/assets/      AdminLTE, Bootstrap, jQuery, Chart.js, CKEditor, Select2
```

Two auth guards are configured: `web` for alumni and `admin` for staff, so both
can be signed in at once. There is no `users` table.

---

## Mail

`MAIL_MAILER` defaults to `log`, so verification codes and password-reset links
are written to `storage/logs/laravel.log` and the app is usable before SMTP is
set up. For real delivery set `MAIL_MAILER=smtp` and fill in the credentials.

> **Security note.** The original `includes/config.php` hardcoded a Gmail
> address and app password, and those are in this repository's git history.
> Revoke that app password before reusing the account.

---

## Alumni account claiming

Alumni are not self-registered. Staff create records (individually or via CSV
import), and a graduate claims theirs at `/register` by entering the last name
and student ID on file, then verifying by emailed code. On first sign-in they
are sent to a profile questionnaire; `forms_completed` gates the rest of the
portal until it is filled in.

## CSV import

`Admin → Manage Alumni → Import CSV` accepts a header row followed by data.
Recognised columns are any fillable field on the `Alumni` model — `firstname`,
`lastname`, `email`, `studentid`, `course`, `batch`, `gender`, `contactnumber`
and so on. `course` and `batch` take the numeric id from the Courses and Batch
Years pages. Rows without a last name and email, or whose email already exists,
are skipped and counted in the summary.

The original used PhpSpreadsheet for `.xlsx`; CSV keeps the import
dependency-free, so save the sheet as CSV first.
