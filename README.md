# SIMS – Student Information Management System

SIMS is a Laravel web app for managing students, courses, subjects, enrollments, grades and reports, with
separate sign-in for admins, staff and students.

## What you need

- Windows, macOS or Linux
- PHP 8.4 or newer, with the usual Laravel extensions (Laragon on Windows includes them)
- Composer
- MySQL, for example through Laragon with phpMyAdmin (the database is named `sims`)

## Step 1: Create the database

1. Start Laragon (or your MySQL server).
2. Open phpMyAdmin and create an empty database named `sims`, with collation `utf8mb4_unicode_ci`.

## Step 2: Install the project

Open a terminal in the project folder, then run:

```
composer install
copy .env.example .env        (macOS/Linux: cp .env.example .env)
php artisan key:generate
```

## Step 3: Check the database settings

Open `.env` and check these lines. The defaults match a stock Laragon install:

```
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=sims
DB_USERNAME=root
DB_PASSWORD=
```

If your MySQL user has a password, enter it on `DB_PASSWORD`.

## Step 4: Create the tables and demo data

```
php artisan migrate:fresh --seed
```

This creates every table and adds demo records. Run it again any time you want to reset the data.

## Step 5: Start the app

```
php artisan serve
```

Open the address it prints (usually http://127.0.0.1:8000) in your browser.

## Step 6: Sign in

| Role    | Email               | Password   |
|---------|---------------------|------------|
| Admin   | admin@sims.test     | password   |
| Staff   | staff@sims.test     | password   |
| Student | student@sims.test   | password   |

Change these passwords before using the app with real data.

## Using the app

- **Dashboard**: a summary of the records.
- **Students**: add, edit and delete students. Student IDs are 8 digits. Tick rows to delete several at once.
- **Courses**: set each course's capacity. A course at capacity can't take more students.
- **Subjects**: every subject must belong to a course.
- **Enrollment**: search for a student, choose the school year and semester, tick the subjects, then press Enroll.
- **Grades**: post grades for each enrollment.
- **Reports**: filter students, then print them or export them to CSV. If rows are ticked, only those are printed or
  exported.
- **Users** (admin only): create admin, staff and student accounts. Staff and admins also need a designation.
- **Password**: change your own password.

## Running the tests

With the server running (`php artisan serve`), the PHP tests are:

```
php artisan test
```

## Troubleshooting

| Problem | What to do |
|---------|------------|
| "Unknown column 'designation'" when adding a user | The database is behind. Run `php artisan migrate`. |
| "Access denied for user 'root'" | Check `DB_USERNAME` and `DB_PASSWORD` in `.env`, then run `php artisan config:clear`. |
| Pages look old or broken after an update | Run `php artisan view:clear` and `php artisan config:clear`, then reload the page. |
| Student ID rejected | IDs must be exactly 8 digits. |
| Port 8000 already in use | Run `php artisan serve --port=8001` and open that address. |

## Credits

Built with [Laravel](https://laravel.com) and MySQL.
