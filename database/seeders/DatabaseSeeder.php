<?php

namespace Database\Seeders;

use App\Models\Book;
use App\Models\Borrowing;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        User::updateOrCreate(
            ['email' => env('ADMIN_EMAIL', 'admin@library.test')],
            ['name' => env('ADMIN_NAME', 'Library Admin'), 'password' => Hash::make(env('ADMIN_PASSWORD', 'password')), 'role' => 'Admin', 'email_verified_at' => now()]
        );

        User::updateOrCreate(
            ['email' => env('STAFF_EMAIL', 'staff@library.test')],
            ['name' => env('STAFF_NAME', 'Library Staff'), 'password' => Hash::make(env('STAFF_PASSWORD', 'password')), 'role' => 'Staff', 'email_verified_at' => now()]
        );

        $books = [
            ['title' => 'Noli Me Tangere', 'author' => 'Jose Rizal', 'isbn' => '9789710000001', 'category' => 'Literature', 'publisher' => 'Classic Books', 'publication_year' => 1887, 'copies_total' => 5],
            ['title' => 'El Filibusterismo', 'author' => 'Jose Rizal', 'isbn' => '9789710000002', 'category' => 'Literature', 'publisher' => 'Classic Books', 'publication_year' => 1891, 'copies_total' => 4],
            ['title' => 'The Little Prince', 'author' => 'Antoine de Saint-Exupery', 'isbn' => '9780156012195', 'category' => 'Fiction', 'publisher' => 'Reynal & Hitchcock', 'publication_year' => 1943, 'copies_total' => 3],
            ['title' => 'Pride and Prejudice', 'author' => 'Jane Austen', 'isbn' => '9780141439518', 'category' => 'Romance', 'publisher' => 'Penguin', 'publication_year' => 1813, 'copies_total' => 4],
            ['title' => 'The Hobbit', 'author' => 'J.R.R. Tolkien', 'isbn' => '9780547928227', 'category' => 'Fantasy', 'publisher' => 'Houghton Mifflin', 'publication_year' => 1937, 'copies_total' => 6],
            ['title' => 'Clean Code', 'author' => 'Robert C. Martin', 'isbn' => '9780132350884', 'category' => 'Technology', 'publisher' => 'Prentice Hall', 'publication_year' => 2008, 'copies_total' => 2],
            ['title' => 'Introduction to Algorithms', 'author' => 'Thomas H. Cormen', 'isbn' => '9780262046305', 'category' => 'Technology', 'publisher' => 'MIT Press', 'publication_year' => 2022, 'copies_total' => 2],
            ['title' => 'The Great Gatsby', 'author' => 'F. Scott Fitzgerald', 'isbn' => '9780743273565', 'category' => 'Fiction', 'publisher' => 'Scribner', 'publication_year' => 1925, 'copies_total' => 3],
            ['title' => 'To Kill a Mockingbird', 'author' => 'Harper Lee', 'isbn' => '9780061120084', 'category' => 'Fiction', 'publisher' => 'J.B. Lippincott', 'publication_year' => 1960, 'copies_total' => 4],
            ['title' => 'Atomic Habits', 'author' => 'James Clear', 'isbn' => '9780735211292', 'category' => 'Self-help', 'publisher' => 'Avery', 'publication_year' => 2018, 'copies_total' => 5],
        ];

        foreach ($books as $data) {
            Book::updateOrCreate(['isbn' => $data['isbn']], $data + ['copies_available' => $data['copies_total']]);
        }

        // Fixed demo identities make the borrowing seed repeatable (no duplicates on reseed).
        $sampleBorrowings = [
            ['email' => 'juan.delacruz@example.test', 'name' => 'Juan Dela Cruz', 'isbn' => '9789710000001', 'days_ago' => 2, 'loan_days' => 14, 'status' => 'Borrowed'],
            ['email' => 'maria.santos@example.test', 'name' => 'Maria Santos', 'isbn' => '9789710000002', 'days_ago' => 5, 'loan_days' => 14, 'status' => 'Borrowed'],
            ['email' => 'pedro.reyes@example.test', 'name' => 'Pedro Reyes', 'isbn' => '9780156012195', 'days_ago' => 3, 'loan_days' => 14, 'status' => 'Borrowed'],
            ['email' => 'ana.garcia@example.test', 'name' => 'Ana Garcia', 'isbn' => '9780141439518', 'days_ago' => 20, 'loan_days' => 14, 'status' => 'Returned'],
            ['email' => 'miguel.torres@example.test', 'name' => 'Miguel Torres', 'isbn' => '9780547928227', 'days_ago' => 1, 'loan_days' => 14, 'status' => 'Borrowed'],
            ['email' => 'sofia.mendoza@example.test', 'name' => 'Sofia Mendoza', 'isbn' => '9780132350884', 'days_ago' => 7, 'loan_days' => 14, 'status' => 'Borrowed'],
            ['email' => 'carlos.ramos@example.test', 'name' => 'Carlos Ramos', 'isbn' => '9780262046305', 'days_ago' => 18, 'loan_days' => 14, 'status' => 'Returned'],
            ['email' => 'lia.cruz@example.test', 'name' => 'Lia Cruz', 'isbn' => '9780743273565', 'days_ago' => 4, 'loan_days' => 14, 'status' => 'Borrowed'],
            ['email' => 'noah.flores@example.test', 'name' => 'Noah Flores', 'isbn' => '9780061120084', 'days_ago' => 9, 'loan_days' => 14, 'status' => 'Borrowed'],
            ['email' => 'ella.bautista@example.test', 'name' => 'Ella Bautista', 'isbn' => '9780735211292', 'days_ago' => 25, 'loan_days' => 14, 'status' => 'Returned'],
        ];

        DB::transaction(function () use ($sampleBorrowings) {
            $admin = User::where('role', 'Admin')->first();
            $staff = User::where('role', 'Staff')->first();
            // Reset the demo copy statuses before rebuilding the repeatable sample transactions.
            DB::table('book_copies')->update(['status' => 'Available']);
            Borrowing::where('borrower_email', 'juan@example.test')->where('borrower_name', 'Juan Dela Cruz')->delete();

            foreach ($sampleBorrowings as $index => $sample) {
                $book = Book::where('isbn', $sample['isbn'])->firstOrFail();
                $borrowDate = now()->subDays($sample['days_ago'])->startOfDay();
                $copy = $book->copies()->where('status', 'Available')->orderBy('id')->firstOrFail();
                $record = Borrowing::updateOrCreate(
                    ['borrower_email' => $sample['email']],
                    [
                        'book_id' => $book->id,
                        'book_copy_id' => $copy->id,
                        'created_by' => $staff?->id ?? $admin?->id,
                        'acknowledged_by' => $sample['status'] === 'Returned' ? ($staff?->id ?? $admin?->id) : null,
                        'borrower_name' => $sample['name'],
                        'borrower_email' => $sample['email'],
                        'borrower_contact_number' => '09' . str_pad((string)(170000000 + $index), 9, '0', STR_PAD_LEFT),
                        'borrow_date' => $borrowDate->toDateString(),
                        'due_date' => $borrowDate->copy()->addDays($sample['loan_days'])->toDateString(),
                        'return_date' => $sample['status'] === 'Returned' ? $borrowDate->copy()->addDays(7)->toDateString() : null,
                        'returned_by' => $sample['status'] === 'Returned' ? $sample['name'] : null,
                        'status' => $sample['status'],
                    ]
                );
                if ($sample['status'] === 'Borrowed') {
                    $copy->update(['status' => 'Borrowed']);
                }
            }

            foreach (Book::all() as $book) {
                $book->update(['copies_total' => $book->copies()->count(), 'copies_available' => $book->copies()->where('status', 'Available')->count()]);
            }
        });
    }
}
