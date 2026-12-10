# Library Management System

A Laravel-based Library Management System for managing library books and borrowing/return transactions. The application provides authenticated Admin and Staff accounts, a dashboard, book records, borrowing records, search, pagination, validation, and role-based deletion.

> **Project note:** This README documents the code in this repository. Replace any remaining documentation TODOs (especially screenshots and confirm the exact Git branch names) before final submission.

## Group Information

| Detail | Information |
|---|---|
| Project | Library Management System |
| Course / Section | IT 110 – 1st Semester, SY 2026–2027 (confirm section) |
| Member 1 / Group Leader | Cubillas – Authentication, roles, dashboard, shared layout and integration |
| Member 2 | Madelo – Book Management (main records module) |
| Member 3 | Pamisa – Borrowing Management (transaction module) |

### Member Branches

The branch names below follow the naming used during development; verify them against the actual GitHub repository before submission.

| Member | Branch |
|---|---|
| Member 1 – Cubillas | `dev-member1-Cubillas` |
| Member 2 – Madelo | `dev-member2-Madelo` |
| Member 3 – Pamisa | `dev-member3-Pamisa` |

Repository: https://github.com/johndoe8083/Final-Lara-Proj-AIBJ2-Cubillas-Madelo-Pamisa

## System Overview

The system is designed for a small library. Admin and Staff users sign in to access the dashboard and management modules.

### Main Features

- Laravel Breeze authentication (login and registration).
- Admin and Staff roles. Only Admin users can delete book and borrowing records.
- Dashboard summary cards and a Chart.js borrowing chart.
- Book Management: list, create, view, edit, delete, search, and pagination.
- Borrowing Management: list, create, view, edit, delete, search, pagination, and book selection through a dropdown.
- Eloquent relationships between books and borrowing records.
- Server-side validation, validation error messages, and success flash messages.
- Inventory tracking: active borrowings reduce available copies; returns and deletion of active borrowing records restore copies.
- Seed data for 10 books and 10 sample borrowing records.

## Technology Stack

- PHP 8.3 or newer
- Laravel 13
- Laravel Breeze authentication
- MySQL / MariaDB
- Blade templates
- JavaScript and Chart.js
- Vite and npm

## Database Design / ERD

The system currently uses three main entities: `users`, `books`, and `borrowings`.

```mermaid
erDiagram
    USERS {
        bigint id PK
        string name
        string email UK
        string password
        string role
    }
    BOOKS {
        bigint id PK
        string title
        string author
        string isbn UK
        string category
        string publisher
        smallint publication_year
        int copies_total
        int copies_available
    }
    BORROWINGS {
        bigint id PK
        bigint book_id FK
        string borrower_name
        string borrower_email
        date borrow_date
        date due_date
        date return_date
        enum status
    }
    BOOKS ||--o{ BORROWINGS : has
```

- One book can have many borrowing records.
- Each borrowing record belongs to one book.
- Users authenticate to access the application. The current borrowing table stores borrower contact details directly and does not link a borrowing record to a user account.

The ERD image is included at [`docs/ERD.png`](docs/ERD.png). Keep this image synchronized with any future database schema changes.

## Requirements by Member

### Member 1 – Authentication, Dashboard, and Integration

- Set up Laravel and Laravel Breeze authentication.
- Implement Admin and Staff roles.
- Restrict record deletion to Admin users.
- Create the dashboard summary cards and Chart.js chart.
- Maintain the shared layout and navigation.
- Review and integrate member work through Pull Requests.

### Member 2 – Book Management

- Book listing and details.
- Create, update, and delete book records.
- Search books and paginate the listing.
- Validate book data, including unique ISBN values.
- Maintain the Eloquent relationship to borrowing records.

### Member 3 – Borrowing Management

- List, create, view, update, and delete borrowing records.
- Select a book through the book dropdown.
- Validate borrower details and borrowing dates.
- Update available book copies when a book is borrowed, returned, or an active borrowing is deleted.
- Use database transactions and row locks for inventory-changing operations.

## Installation Guide (Windows / XAMPP)

### Prerequisites

Install PHP 8.3+, Composer, Node.js/npm, and XAMPP (Apache and MySQL/MariaDB). Make sure the PHP extensions required by Laravel and Composer are enabled.

### 1. Get the project

Clone the repository or extract the project ZIP. Open the project root in VS Code or a terminal.

```powershell
cd C:\xampp\htdocs\LibraryManagementSystem
```

### 2. Install dependencies

```powershell
composer install
npm.cmd install
```

### 3. Configure the environment

If `.env` does not exist, copy the example file:

```powershell
Copy-Item .env.example .env
```

Create a MySQL database named `library_management` in phpMyAdmin (or use the database name you configure). Open `.env` and check `DB_HOST`, `DB_PORT`, `DB_DATABASE`, `DB_USERNAME`, and `DB_PASSWORD` against your local XAMPP settings. The supplied example uses port `3308`; change it if your MySQL server uses another port.

Generate the application key:

```powershell
php artisan key:generate
```

### 4. Create tables and demo data

For a **new development database** where you are allowed to erase existing tables and data:

```powershell
php artisan migrate:fresh --seed
```

If you already have data you need to preserve, use:

```powershell
php artisan migrate --seed
```

The seeder creates the demo Admin and Staff accounts, 10 sample books, and 10 sample borrowing records. It also recalculates available book copies from active borrowing records.

### 5. Build frontend assets and run the application

```powershell
npm.cmd run build
php artisan serve
```

Open http://127.0.0.1:8000 in your browser. During frontend development, `npm.cmd run dev` can be used in a separate terminal instead of `npm.cmd run build`.

7. Start the Laravel development server.

The default values in `.env.example` are:

| Role | Email | Password |
|---|---|---|
| Admin | `admin@library.test` | `password` |
| Staff | `staff@library.test` | `password` |

These are local classroom/demo credentials only. The seeder reads `ADMIN_EMAIL`, `ADMIN_PASSWORD`, `STAFF_EMAIL`, and `STAFF_PASSWORD` from `.env`. Change them before sharing or deploying the application. Never commit your real `.env` file.

## User Guide

### Admin

1. Sign in using the Admin demo account.
2. Use the dashboard to view library summaries and the borrowing chart.
3. Open **Books** to search, view, add, or edit book records.
4. Open **Borrowings** to record a loan, choose its book, and manage its status.
5. Admin users can delete book and borrowing records. Deleting an active borrowing restores one available copy to the related book.

### Staff

1. Sign in using the Staff demo account.
2. Use the dashboard, Books, and Borrowings pages.
3. Staff can view, create, and update records but cannot delete them.
4. When a borrowing is marked Returned, the related book's available-copy count is restored.

## Screenshots

The final project instructions require screenshots of each module. Add genuine screenshots captured from the running application to `docs/screenshots/` and update this list before submission:

- `login.png` – Login page
- `dashboard.png` – Dashboard summary cards and chart
- `books-index.png` – Book list, search, and pagination
- `books-create.png` – Add book form
- `books-show.png` – Book details
- `borrowings-index.png` – Borrowing list
- `borrowings-create.png` – New borrowing form with book dropdown
- `borrowings-show.png` – Borrowing details

No screenshots are fabricated or included as substitutes; capture them from your own running application.

## Git Workflow

- Each member works on their assigned development branch.
- Push work to the member's own branch, not directly to `main`.
- Open a Pull Request targeting `main`.
- The Group Leader reviews and merges each Pull Request.
- The course project instructions require at least 10 meaningful commits per member.

Check the repository's actual branch list and commit history before final submission; the branch names in this README are to be confirmed.

## Testing Checklist

Before presenting, verify these behaviors in the running application:

- [ ] Admin and Staff can log in.
- [ ] Staff receives a forbidden response when attempting to delete a record.
- [ ] Admin can delete records.
- [ ] Book create, view, edit, delete, search, and pagination work.
- [ ] Borrowing create, view, edit, delete, search, and pagination work.
- [ ] Creating an active borrowing decreases available copies by one.
- [ ] Marking an active borrowing as Returned restores one copy.
- [ ] Changing an active borrowing to a different book updates both books' stock correctly.
- [ ] An unavailable replacement book is rejected without changing either book's stock or the borrowing record.
- [ ] Deleting an active borrowing restores one copy.
- [ ] Running the seeder repeatedly does not duplicate the 10 sample borrowing records.

## Security Notes

- `.env` contains local secrets and must not be committed.
- Use `.env.example` as the configuration template.
- Change default demo passwords before deploying or publicly sharing the system.
- Keep `APP_DEBUG=false` in production.

## Project Documentation

The separate course documentation must be at least 20 pages on long bond paper (8.5 × 13 inches) and include a title page, table of contents, introduction/system overview, member assignments, ERD, feature screenshots, installation guide, user guide for each module, GitHub repository link and branch summary, and references.

## License

This project was developed for an academic course. No separate open-source license has been assigned.

## December 2026 borrowing and physical-copy updates

The latest update adds the following:

- `borrowings.created_by` and `borrowings.acknowledged_by` are foreign keys to `users.id`. The account that records a borrowing is saved as its creator; the signed-in staff/admin account is saved when a return is acknowledged.
- Borrower contact numbers are stored on each borrowing as `borrower_contact_number`.
- `returned_by` records the name of the person who physically handed back the book. `return_date` is the actual return date.
- A new `book_copies` table stores one row per physical copy. Each copy receives a unique serial number such as `BK-0001-0001` and has an `Available` or `Borrowed` status.
- Available copies are counted from available rows in `book_copies`; borrowing and return actions update copy status and the book's available count.
- `due_date` remains the expected deadline. `return_date` is the actual date received; they are different dates and both are retained.

### Applying the update to an existing local installation

1. Back up your `library_management` database first (phpMyAdmin → Export).
2. Copy the updated project files into your project folder. Keep your existing `.env` file; do not replace it with `.env.example`.
3. From the project folder, run:

   ```bash
   php artisan migrate
   ```

   The new migrations add the user/contact/audit fields, create `book_copies`, generate serial numbers for existing copies, and associate existing active borrowing records with available physical copies where possible.
4. If you want the bundled demo data refreshed, run `php artisan db:seed`. This will reset/rebuild the demo borrowing examples, so do this only if you are comfortable refreshing those sample records.
5. Run the application as usual (`php artisan serve`, and your normal Vite build/dev command).

Do not run `php artisan migrate:fresh` on a database containing records you need; it drops and recreates all tables.
