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

<img width="3985" height="8192" alt="Library Borrowing Data Model-2026-12-08-041311" src="https://github.com/user-attachments/assets/fc977962-2618-4b65-8752-e6146aa269d4" />

The database has six tables.

books is the main records table. It stores the title, author, unique ISBN, category, publisher, publication year, total copies, and available copies.
book_copies stores one row for every physical copy of a book. Each copy has a unique serial number (for example BK-0001-0001) and a status of Available or Borrowed. One book has many copies.
users stores the system accounts: name, unique email, contact number, password, and role (Admin or Staff).

borrowings is the transaction table. It stores the borrower's name, email, and contact number, the borrow date, due date, actual return date, who physically returned the book, and the status. It has foreign keys to books (book_id), book_copies (book_copy_id), and three to users: user_id (the borrower's account), created_by (who recorded the loan), and acknowledged_by (who confirmed the return).
sessions keeps login sessions and belongs to a user. password_reset_tokens supports password resets and has no foreign keys.

Relationships: one book has many copies; one book appears in many borrowings; one copy can be lent many times; and one user can be linked to many borrowings, as borrower, creator, or acknowledger. due_date is the expected deadline, while return_date is the actual date the book came back.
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

## Project Setup and Installation Guide

The setup process prepares the Library Management System for local development and testing. It involves installing the required dependencies, configuring the environment, connecting the application to the database, and preparing the frontend assets.

Follow these steps to run the project:

### 1. Install Composer Dependencies

```bash
composer install
```

This command installs the PHP packages required by Laravel and the application.

### 2. Configure the Environment File

Create a `.env` file by copying the provided example:

```bash
cp .env.example .env
```

On Windows PowerShell, you can use:

```powershell
Copy-Item .env.example .env
```

The `.env` file contains the application's local configuration, including database connection settings. Update the database name, username, password, and port to match your local MySQL configuration.

### 3. Generate the Application Key

```bash
php artisan key:generate
```

This command generates the application encryption key required by Laravel to protect session data and other encrypted information.

### 4. Run Database Migrations and Seeders

```bash
php artisan migrate --seed
```

This command creates the required database tables using Laravel migrations and inserts the initial sample data through the database seeder, including demo accounts and sample library records.

### 5. Install Node.js Dependencies

```bash
npm install
```

This command installs the JavaScript packages required by the application's frontend and Vite development tools.

### 6. Start the Frontend Development Server

```bash
npm run dev
```

This command starts the Vite development server, which processes and serves the frontend assets while the application is being developed.

### 7. Start the Laravel Development Server

```bash
php artisan serve
```

After starting the servers, open the local application address provided by Laravel, normally:

`http://127.0.0.1:8000`

## Default Admin and Staff Login Accounts

The Library Management System provides two default user accounts for testing and demonstration purposes. These accounts are automatically created when the Laravel database seeder is executed using `php artisan migrate --seed` or `php artisan db:seed`.

### Admin Account

| Field | Details |
|---|---|
| Role | Admin |
| Email | `admin@library.test` |
| Password | `password` |

The Admin account has administrative privileges, including the ability to manage records and delete book and borrowing records.

### Staff Account

| Field | Details |
|---|---|
| Role | Staff |
| Email | `staff@library.test` |
| Password | `password` |

The Staff account can access the system's main modules and perform permitted book and borrowing management operations but cannot delete records.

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

Dashboard (Member 1 – Cubillas)

<img width="1307" height="909" alt="Screenshot 2026-11-30 114630" src="https://github.com/user-attachments/assets/9e395484-6282-4328-80d9-20f62346abd8" />

The dashboard is the landing page after login. The top bar shows the shared navigation (Dashboard, Books, Borrowings), the signed-in user with their role, and a Log out button. Four summary cards show total book titles (10), currently borrowed (7), overdue (0), and returned (3). The Chart.js bar chart shows the number of borrowing records per month in 2026, and the Quick navigation panel links straight to the Book and Borrowing modules.
The final project instructions require screenshots of each module. Add genuine screenshots captured from the running application to `docs/screenshots/` and update this list before submission:

Book Management (Member 2 – Madelo)

<img width="1309" height="884" alt="Screenshot 2026-11-30 114650" src="https://github.com/user-attachments/assets/3c987651-a4da-458d-b29f-a4dde6515879" />

The Books page lists all book records in a table with Title, Author, ISBN, and Available copies (available / total, for example 4 / 5). A search box filters by title, author, or ISBN, with Search and Clear buttons. Each row has View, Edit, and Delete actions, and the + Add Book button opens the create form. Delete is restricted to Admin users.

Borrowing Management (Member 3 – Pamisa)

<img width="1301" height="908" alt="Screenshot 2026-11-30 114703" src="https://github.com/user-attachments/assets/0be83355-135b-4724-aa15-54be38f0cffc" />

The Borrowings page lists every borrowing transaction with the Borrower, Book, Borrowed date, Due date, and a color-coded Status badge (yellow for Borrowed, green for Returned). A search box filters by borrower or book. Each row has View, Edit, and Delete actions, and the + Record Borrowing button opens the form where the book is chosen from a dropdown.

## Git Workflow

- Each member works on their assigned development branch.
- Push work to the member's own branch, not directly to `main`.
- Open a Pull Request targeting `main`.
- The Group Leader reviews and merges each Pull Request.
- The course project instructions require at least 10 meaningful commits per member.

Check the repository's actual branch list and commit history before final submission; the branch names in this README are to be confirmed.

## Testing Checklist

Before presenting, verify these behaviors in the running application:

- [/] Admin and Staff can log in.
- [/] Staff receives a forbidden response when attempting to delete a record.
- [/] Admin can delete records.
- [/] Book create, view, edit, delete, search, and pagination work.
- [/] Borrowing create, view, edit, delete, search, and pagination work.
- [/] Creating an active borrowing decreases available copies by one.
- [/] Marking an active borrowing as Returned restores one copy.
- [/] Changing an active borrowing to a different book updates both books' stock correctly.
- [/] An unavailable replacement book is rejected without changing either book's stock or the borrowing record.
- [/] Deleting an active borrowing restores one copy.
- [/] Running the seeder repeatedly does not duplicate the 10 sample borrowing records.

## Security Notes

- `.env` contains local secrets and must not be committed.
- Use `.env.example` as the configuration template.
- Change default demo passwords before deploying or publicly sharing the system.
- Keep `APP_DEBUG=false` in production.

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
