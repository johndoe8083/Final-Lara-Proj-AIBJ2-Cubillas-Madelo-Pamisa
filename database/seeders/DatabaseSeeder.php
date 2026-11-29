<?php

namespace Database\Seeders;

use App\Models\Book;
use App\Models\Borrowing;
use App\Models\User;
use Illuminate\Database\Seeder;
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
            ['title'=>'Noli Me Tangere','author'=>'Jose Rizal','isbn'=>'978971 વાંચ0001','category'=>'Literature','publisher'=>'Classic Books','publication_year'=>1887,'copies_total'=>5,'copies_available'=>5],
            ['title'=>'El Filibusterismo','author'=>'Jose Rizal','isbn'=>'9789710000002','category'=>'Literature','publisher'=>'Classic Books','publication_year'=>1891,'copies_total'=>4,'copies_available'=>4],
            ['title'=>'The Little Prince','author'=>'Antoine de Saint-Exupery','isbn'=>'9780156012195','category'=>'Fiction','publisher'=>'Reynal & Hitchcock','publication_year'=>1943,'copies_total'=>3,'copies_available'=>3],
            ['title'=>'Pride and Prejudice','author'=>'Jane Austen','isbn'=>'9780141439518','category'=>'Romance','publisher'=>'Penguin','publication_year'=>1813,'copies_total'=>4,'copies_available'=>4],
            ['title'=>'The Hobbit','author'=>'J.R.R. Tolkien','isbn'=>'9780547928227','category'=>'Fantasy','publisher'=>'Houghton Mifflin','publication_year'=>1937,'copies_total'=>6,'copies_available'=>6],
            ['title'=>'Clean Code','author'=>'Robert C. Martin','isbn'=>'9780132350884','category'=>'Technology','publisher'=>'Prentice Hall','publication_year'=>2008,'copies_total'=>2,'copies_available'=>2],
            ['title'=>'Introduction to Algorithms','author'=>'Thomas H. Cormen','isbn'=>'9780262046305','category'=>'Technology','publisher'=>'MIT Press','publication_year'=>2022,'copies_total'=>2,'copies_available'=>2],
            ['title'=>'The Great Gatsby','author'=>'F. Scott Fitzgerald','isbn'=>'9780743273565','category'=>'Fiction','publisher'=>'Scribner','publication_year'=>1925,'copies_total'=>3,'copies_available'=>3],
            ['title'=>'To Kill a Mockingbird','author'=>'Harper Lee','isbn'=>'9780061120084','category'=>'Fiction','publisher'=>'J.B. Lippincott','publication_year'=>1960,'copies_total'=>4,'copies_available'=>4],
            ['title'=>'Atomic Habits','author'=>'James Clear','isbn'=>'9780735211292','category'=>'Self-help','publisher'=>'Avery','publication_year'=>2018,'copies_total'=>5,'copies_available'=>5],
        ];

        foreach ($books as $data) {
            // Correct the first sample ISBN to a numeric, unique classroom value.
            if ($data['title'] === 'Noli Me Tangere') $data['isbn'] = '9789710000001';
            Book::updateOrCreate(['isbn' => $data['isbn']], $data);
        }

        if (Borrowing::count() === 0) {
            $book = Book::where('isbn', '9789710000001')->first();
            Borrowing::create([
                'book_id' => $book->id,
                'borrower_name' => 'Juan Dela Cruz',
                'borrower_email' => 'juan@example.test',
                'borrow_date' => now()->subDays(2)->toDateString(),
                'due_date' => now()->addDays(12)->toDateString(),
                'status' => 'Borrowed',
            ]);
            $book->decrement('copies_available');
        }
    }
}
