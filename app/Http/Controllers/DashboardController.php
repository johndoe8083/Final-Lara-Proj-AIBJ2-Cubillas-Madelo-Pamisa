<?php

namespace App\Http\Controllers;

use App\Models\Book;
use App\Models\Borrowing;

class DashboardController extends Controller
{
    public function __invoke()
    {
        $totalBooks = Book::count();
        $activeBorrowings = Borrowing::where('status', 'Borrowed')->count();
        $overdueBorrowings = Borrowing::where('status', 'Borrowed')
            ->whereDate('due_date', '<', now()->toDateString())
            ->count();
        $returnedBorrowings = Borrowing::where('status', 'Returned')->count();

        // Group in PHP so the chart works with both MySQL and SQLite databases.
        $monthlyBorrowings = Borrowing::whereYear('borrow_date', now()->year)
            ->get(['borrow_date'])
            ->groupBy(fn ($borrowing) => (int) $borrowing->borrow_date->format('n'));

        $chartLabels = ['Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun', 'Jul', 'Aug', 'Sep', 'Oct', 'Nov', 'Dec'];
        $chartValues = [];

        for ($month = 1; $month <= 12; $month++) {
            $chartValues[] = $monthlyBorrowings->get($month, collect())->count();
        }

        return view('dashboard', compact(
            'totalBooks',
            'activeBorrowings',
            'overdueBorrowings',
            'returnedBorrowings',
            'chartLabels',
            'chartValues'
        ));
    }
}
