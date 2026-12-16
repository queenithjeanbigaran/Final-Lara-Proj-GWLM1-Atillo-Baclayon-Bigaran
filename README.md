# ShelfWise

ShelfWise is a web-based Library Information Management System built with Laravel. It will help library staff manage the book catalog, Student and Instructor patrons, reservations, borrowing and returns, overdue fines, and payment records. Admin and Staff accounts will have different access rights, and important actions will be recorded in an audit trail.

This repository is the shared application for the IT 110 final project. Member 1's authentication and dashboard foundation is in place; the remaining modules are assigned below.

## Team and modules

| Member | Module assignment | Branch |
| --- | --- | --- |
| **Member 1 / Group Leader:** Queenith Jean Bigaran | Laravel setup and authentication; Admin/Staff roles; shared navigation; dashboard summary cards and Chart.js chart; pull request reviews and merges | `dev-member1-Bigaran` |
| **Member 2:** Rubie Jane Baclayon | Book categories, books, member types, and library members; migrations, models, seeders, CRUD, validation, search and pagination, and live search/delete confirmation | `dev-member2-Baclayon` |
| **Member 3:** Sheina Mae Atillo | Reservation and borrowing statuses, reservations, borrowings/returns, and fine payments; status and stock updates, due dates, fine calculation, and payment recording | `dev-member3-Atillo` |

Each member should work on their own branch and open a pull request to `main`. The group leader reviews and merges pull requests. Do not push project work directly to `main`.

## Data model

The approved 3NF Crow's Foot ERD is based on the project brief:

![ShelfWise entity relationship diagram](docs/erd/shelfwise-erd.png)

It covers system users, member types and library members, book categories and books, reservation and borrowing statuses, reservations, borrowings, fine payments, library settings, and activity logs.

## Requirements

- PHP 8.3 or newer with the extensions required by Laravel
- Composer
- Node.js and npm

## Local setup

From the repository root, install the PHP and JavaScript dependencies and prepare the default SQLite database:

```bash
composer install
cp .env.example .env
touch database/database.sqlite
php artisan key:generate
npm install
php artisan migrate --seed
npm run build
```

The starter `.env.example` uses SQLite. If you choose another database, update the `DB_*` values in `.env` before running migrations. Start the Laravel server with:

```bash
php artisan serve
```

For frontend hot reload while developing, run `npm run dev` in a second terminal. Re-run `npm run build` when you want to use compiled frontend assets without the Vite development server.

## Demo accounts

The project brief lists these intended demo credentials for the Admin and Staff roles:

| Role | Email | Password |
| --- | --- | --- |
| Admin | `admin@library.test` | `password` |
| Staff | `staff@library.test` | `password` |

Both accounts are created by `php artisan migrate --seed`. New registrations receive the Staff role. Protect every record-deletion route with the `can:delete-records` middleware so only Admin accounts can delete records.

## Laravel resources

- [Laravel documentation](https://laravel.com/docs)
- [Laravel Learn](https://laravel.com/learn)
- [Laracasts](https://laracasts.com)
