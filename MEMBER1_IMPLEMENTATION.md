# Member 1 implementation — Library Management System

This project archive includes the Member 1 (Group Leader) work and the shared navigation for the three-member Library Management System.

## Navigation
- Dashboard
- Books
- Borrowings
- Current signed-in user's name and role
- Log out
- Responsive mobile navigation menu
- Active-page highlighting

## Member 1 responsibilities implemented
1. Laravel Breeze authentication is included in the project (login and registration).
2. Admin and Staff roles are supported. New public registrations are assigned the Staff role.
3. Admin-only deletion is enforced by the `admin` middleware on both delete routes. The controllers also retain their own Admin checks.
4. Dashboard summary cards show total book titles, currently borrowed records, overdue records, and returned records.
5. Dashboard includes a Chart.js bar chart for monthly borrowing activity.
6. Shared layout, navigation, success/error messages, and delete confirmation are maintained.

## Run locally (XAMPP / Windows)
1. Extract the project folder into `C:\xampp\htdocs`.
2. Open a terminal in the project folder.
3. Copy `.env.example` to `.env` if `.env` does not exist.
4. For XAMPP MySQL, set these values in `.env` and create the matching database in phpMyAdmin:

```dotenv
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=library_management_system
DB_USERNAME=root
DB_PASSWORD=
```

   (Alternatively, keep SQLite if that is how your existing local project is configured.)
5. Run:

```bash
composer install
php artisan key:generate
php artisan migrate --seed
npm install
npm run dev
```

6. In another terminal, run:

```bash
php artisan serve
```

7. Open the local URL shown by Artisan (usually `http://127.0.0.1:8000`).

## Seeded login accounts
- Admin: `admin@library.test` / `password`
- Staff: `staff@library.test` / `password`

Change these classroom/demo passwords before using the application outside a local demo.

## Notes
- The archive intentionally excludes `vendor`, `node_modules`, `.git`, the local `.env`, and the local SQLite database. Install dependencies and use your own `.env` settings on the target computer.
- PHP syntax checks passed for the changed route, middleware, dashboard controller, bootstrap, and registration controller files.
- Member 1 must still review and merge the other members' Pull Requests and ensure each member has the required meaningful commits. Those GitHub actions cannot be completed by editing this local project archive.
