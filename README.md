# Library Management System

A Laravel-based Library Management System for managing the library's book catalog and borrowing records. The application includes authenticated Admin and Staff roles, book and borrowing workflows, and a dashboard.

## Main Features

- User authentication (login and logout).
- Role-based access for Admin and Staff accounts.
- Dashboard for the library system.
- Book management: create, view, search/list, and update book records.
- Borrowing management: create, view, edit, and list borrowing records.
- Borrowing status tracking: `Borrowed` and `Returned`.
- Inventory tracking: available book copies are deducted when a book is borrowed and restored when it is returned or an active borrowing record is deleted.
- Search and pagination for borrowing records.
- Admin-only deletion of book and borrowing records.
- Database seeding with demo users, 10 sample books, and 10 sample borrowing records.

## Technology Stack

- PHP and Laravel
- MySQL / MariaDB
- Blade templates
- Vite and npm for frontend assets
- Composer for PHP dependencies

## Requirements

Install the following before setting up the project:

- PHP version supported by the Laravel version in `composer.json`
- Composer
- MySQL or MariaDB (XAMPP can provide Apache, PHP, and MySQL on Windows)
- Node.js and npm
- Git (optional, for cloning and contributing)

## Installation (Windows / XAMPP)

1. Clone the repository or extract the project into your web-project folder.

   ```powershell
   git clone https://github.com/johndoe8083/Final-Lara-Proj-AIBJ2-Cubillas-Madelo-Pamisa.git
   cd Final-Lara-Proj-AIBJ2-Cubillas-Madelo-Pamisa
   ```

2. Install the PHP and JavaScript dependencies.

   ```powershell
   composer install
   npm.cmd install
   ```

3. Create your local environment file if it does not already exist.

   ```powershell
   Copy-Item .env.example .env
   ```

4. Configure the database values in `.env`. Create the database in phpMyAdmin first, then set the matching values. For a typical local XAMPP setup:

   ```dotenv
   DB_CONNECTION=mysql
   DB_HOST=127.0.0.1
   DB_PORT=3306
   DB_DATABASE=library_management
   DB_USERNAME=root
   DB_PASSWORD=
   ```

   Use the database name, username, password, and port configured on your own machine.

5. Generate the application key, run migrations, and load the sample data.

   ```powershell
   php artisan key:generate
   php artisan migrate --seed
   ```

6. Build the frontend assets.

   ```powershell
   npm.cmd run build
   ```

7. Start the Laravel development server.

   ```powershell
   php artisan serve
   ```

8. Open the local URL printed by Artisan (normally `http://127.0.0.1:8000`) in your browser. Make sure the MySQL service is running in XAMPP.

## Demo Accounts

The seeder creates these development accounts by default:

| Role | Email | Password |
|---|---|---|
| Admin | `admin@library.test` | `password` |
| Staff | `staff@library.test` | `password` |

You can override the account details using `ADMIN_EMAIL`, `ADMIN_NAME`, `ADMIN_PASSWORD`, `STAFF_EMAIL`, `STAFF_NAME`, and `STAFF_PASSWORD` in your local `.env` before running the seeder. These are demo credentials; change them for any deployment beyond local development.

## Inventory Rules

- Creating a borrowing with status `Borrowed` deducts one available copy.
- Creating a borrowing with status `Returned` does not deduct stock.
- Changing a borrowing from `Borrowed` to `Returned` restores one copy.
- Changing a returned record back to `Borrowed` deducts one copy only if one is available.
- Changing the book on an active borrowing returns the old book's copy and deducts a copy from the newly selected book.
- Deleting an active borrowing restores its copy.
- Inventory updates are performed in database transactions with row locks to reduce inconsistent stock updates during simultaneous requests.

## Useful Artisan Commands

Run these from the project root:

| Command | Purpose |
|---|---|
| `php artisan serve` | Start the local Laravel development server |
| `php artisan migrate` | Apply pending database migrations |
| `php artisan migrate --seed` | Apply migrations and insert/update demo data |
| `php artisan db:seed` | Run the database seeder again |
| `php artisan route:list` | Display registered routes |
| `php artisan optimize:clear` | Clear Laravel's cached configuration, routes, and views |

You do not need to reinstall Composer/npm dependencies every time you edit application code. Run `composer install` or `npm.cmd install` when dependencies change or when setting up a fresh copy. Run `npm.cmd run build` when you need to rebuild production frontend assets; during development, use `npm.cmd run dev` if the Vite development server is configured.

## Git Workflow

Use a feature branch rather than committing directly to `main`.

```powershell
git switch main
git pull origin main
git switch -c feature/your-change
# make and test your changes
git add .
git commit -m "Describe your changes"
git push -u origin feature/your-change
```

Then open a Pull Request on GitHub from your feature branch into `main`. Review and test the changes before merging.

## Troubleshooting

- **Database connection error:** Confirm MySQL is running and the `DB_*` values in `.env` match the database you created.
- **Missing application key:** Run `php artisan key:generate`.
- **Missing dependencies:** Run `composer install` and `npm.cmd install`.
- **Changes to routes/config are not showing:** Run `php artisan optimize:clear`.
- **Frontend assets are missing:** Run `npm.cmd run build` or `npm.cmd run dev`.
- **Port 8000 is already in use:** Start Artisan on another port, for example `php artisan serve --port=8001`.

## Project Notes

- Do not commit your local `.env` file, passwords, or generated dependency folders such as `vendor` and `node_modules`.
- Keep `.env.example` updated with variable names only; do not put real secrets in it.
- The seeded sample borrowing dates are fixed so running the seeder repeatedly does not create a new set of duplicate sample records.
