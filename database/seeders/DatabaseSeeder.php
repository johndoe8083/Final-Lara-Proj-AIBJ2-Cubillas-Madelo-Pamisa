<?php

namespace Database\\Seeders;

use App\\Models\\Book;
use App\\Models\\Borrowing;
use App\\Models\\User;
use Illuminate\\Database\\Seeder;
use Illuminate\\Support\\Facades\\DB;
use Illuminate\\Support\\Facades\\Hash;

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
            ['title'=>'Noli Me Tangere','author'=>'Jose Rizal','isbn'=>'9789710000001','category'=>'Literature','publisher'=>'Classic Books','publication_year'=>1887,'copies_total'=>5],
            ['title'=>'El Filibusterismo','author'=>'Jose Rizal','isbn'=>'9789710000002','category'=>'Literature','publisher'=>'Classic Books','publication_year'=>1891,'copies_total'=>4],
            ['title'=>'The Little Prince','author'=>'Antoine de Saint-Exupery','isbn'=>'9780156012195','category'=>'Fiction','publisher'=>'Reynal & Hitchcock','publication_year'=>1943,'copies_total'=>3],
            ['title'=>'Pride and Prejudice','author'=>'Jane Austen','isbn'=>'9780141439518','category'=>'Romance','publisher'=>'Penguin','publication_year'=>1813,'copies_total'=>4],
            ['title'=>'The Hobbit','author'=>'J.R.R. Tolkien','isbn'=>'9780547928227','category'=>'Fantasy','publisher'=>'Houghton Mifflin','publication_year'=>1937,'copies_total'=>6],
            ['title'=>'Clean Code','author'=>'Robert C. Martin','isbn'=>'9780132350884','category'=>'Technology','publisher'=>'Prentice Hall','publication_year'=>2008,'copies_total'=>2],
            ['title'=>'Introduction to Algorithms','author'=>'Thomas H. Cormen','isbn'=>'9780262046305','category'=>'Technology','publisher'=>'MIT Press','publication_year'=>2022,'copies_total'=>2],
            ['title'=>'The Great Gatsby','author'=>'F. Scott Fitzgerald','isbn'=>'9780743273565','category'=>'Fiction','publisher'=>'Scribner','publication_year'=>1925,'copies_total'=>3],
            ['title'=>'To Kill a Mockingbird','author'=>'Harper Lee','isbn'=>'9780061120084','category'=>'Fiction','publisher'=>'J.B. Lippincott','publication_year'=>1960,'copies_total'=>4],
            ['title'=>'Atomic Habits','author'=>'James Clear','isbn'=>'9780735211292','category'=>'Self-help','publisher'=>'Avery','publication_year'=>2018,'copies_total'=>5],
        ];

        foreach ($books as $data) {
            Book::updateOrCreate(
                ['isbn' => $data['isbn']],
                $data + ['copies_available' => $data['copies_total']]
            );
        }

        // Stable sample dates and emails make this seeder safe to run more than once.
        $sampleBorrowings = [
            ['isbn'=>'9789710000001','name'=>'Juan Dela Cruz','email'=>'juan@example.test','borrow_date'=>'2026-11-15','due_date'=>'2026-12-15','status'=>'Borrowed'],
            ['isbn'=>'9789710000002','name'=>'Maria Santos','email'=>'maria@example.test','borrow_date'=>'2026-11-16','due_date'=>'2026-12-16','status'=>'Borrowed'],
            ['isbn'=>'9780156012195','name'=>'Pedro Reyes','email'=>'pedro@example.test','borrow_date'=>'2026-11-17','due_date'=>'2026-12-17','status'=>'Borrowed'],
            ['isbn'=>'9780141439518','name'=>'Ana Garcia','email'=>'ana@example.test','borrow_date'=>'2026-11-18','due_date'=>'2026-11-25','status'=>'Returned'],
            ['isbn'=>'9780547928227','name'=>'Jose Cruz','email'=>'jose@example.test','borrow_date'=>'2026-11-19','due_date'=>'2026-12-19','status'=>'Borrowed'],
            ['isbn'=>'9780132350884','name'=>'Liza Mendoza','email'=>'liza@example.test','borrow_date'=>'2026-11-20','due_date'=>'2026-11-27','status'=>'Returned'],
            ['isbn'=>'9780262046305','name'=>'Carlo Lim','email'=>'carlo@example.test','borrow_date'=>'2026-11-21','due_date'=>'2026-12-21','status'=>'Borrowed'],
            ['isbn'=>'9780743273565','name'=>'Bea Torres','email'=>'bea@example.test','borrow_date'=>'2026-11-22','due_date'=>'2026-11-29','status'=>'Returned'],
            ['isbn'=>'9780061120084','name'=>'Mark Flores','email'=>'mark@example.test','borrow_date'=>'2026-11-23','due_date'=>'2026-12-23','status'=>'Borrowed'],
            ['isbn'=>'9780735211292','name'=>'Ella Ramos','email'=>'ella@example.test','borrow_date'=>'2026-11-24','due_date'=>'2026-12-01','status'=>'Returned'],
        ];

        DB::transaction(function () use ($sampleBorrowings) {
            foreach ($sampleBorrowings as $sample) {
                $book = Book::where('isbn', $sample['isbn'])->firstOrFail();

                Borrowing::updateOrCreate(
                    [
                        'borrower_email' => $sample['email'],
                        'book_id' => $book->id,
                        'borrow_date' => $sample['borrow_date'],
                    ],
                    [
                        'borrower_name' => $sample['name'],
                        'due_date' => $sample['due_date'],
                        'status' => $sample['status'],
                        'return_date' => $sample['status'] === 'Returned' ? $sample['due_date'] : null,
                    ]
                );
            }

            // Recalculate instead of decrementing during each seed run. This keeps
            // inventory accurate and prevents duplicate stock deductions.
            Book::query()->each(function (Book $book) {
                $activeBorrowings = $book->borrowings()
                    ->where('status', 'Borrowed')
                    ->count();

                $book->update([
                    'copies_available' => max(0, $book->copies_total - $activeBorrowings),
                ]);
            });
        });
    }
}
