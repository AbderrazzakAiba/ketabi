# Ketabi (كتابي)

A library management system for a university institute, built with Laravel 11. Students and professors browse the catalogue, borrow books and request titles. Staff handle returns, loan extensions and stock.

School project, 2025. It is not deployed and is not production-ready (see [Known limits](#known-limits)).

## What it does

- **Accounts:** token login with Laravel Sanctum. An account must be approved before it can log in.
- **Catalogue:** books, publishers and physical copies, each copy with its own state (available, on loan, lost, damaged, in repair).
- **Loans:** in-library, external and online loans, with a limit per role (3 for students, 5 for professors). A user with an overdue loan cannot borrow again.
- **Extensions:** a borrower asks for more time and an employee approves or refuses. A loan can be extended to 15 days in total.
- **Book requests:** users request a title, and staff review the request.
- **Reminders:** a daily command for loans that are due soon or overdue.

## Stack

PHP 8.2, Laravel 11, Sanctum, Blade. SQLite by default; set another database in `.env`.

## Code layout

| Path | Content |
|---|---|
| `app/Http/Controllers/API` | REST endpoints |
| `app/Http/Requests` | Input validation |
| `app/Policies` | Access rules per model |
| `app/Enums` | Roles and statuses |
| `routes/api.php` | API routes |
| `tests` | Feature and unit tests |

## Run it locally

```bash
git clone https://github.com/AbderrazzakAiba/ketabi.git
cd ketabi
composer install
cp .env.example .env
php artisan key:generate
touch database/database.sqlite
php artisan migrate --seed
php artisan serve
```

The seeder creates a local demo admin: `admin@example.com` / `password`. Change it before using the project anywhere else.

## Known limits

- Most feature tests were written for an earlier version of the code and currently fail. They need updating.
- The admin web pages in `routes/web.php` have no login check yet.
- `POST /api/test-email` is a development route without authentication. Remove it before any deployment.

## Author

Abderrazzak Aiba, [LinkedIn](https://www.linkedin.com/in/abderrazzak-aiba)
