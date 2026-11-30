<?php

namespace App\\Http\\Controllers;

use App\\Models\\Book;
use App\\Models\\Borrowing;
use Illuminate\\Database\\Eloquent\\ModelNotFoundException;
use Illuminate\\Http\\Request;
use Illuminate\\Support\\Facades\\DB;
use Illuminate\\Validation\\Rule;
use Illuminate\\Validation\\ValidationException;

class BorrowingController extends Controller
{
    public function index(Request $request)
    {
        $search = $request->string('search')->toString();

        $borrowings = Borrowing::with('book')
            ->when($search, fn ($query) => $query->where('borrower_name', 'like', "%{$search}%")
                ->orWhereHas('book', fn ($q) => $q->where('title', 'like', "%{$search}%")))
            ->latest()
            ->paginate(10)
            ->withQueryString();

        return view('borrowings.index', compact('borrowings', 'search'));
    }

    public function create()
    {
        $books = Book::orderBy('title')->get();
        return view('borrowings.create', ['borrowing' => new Borrowing(), 'books' => $books]);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'book_id' => ['required', 'exists:books,id'],
            'borrower_name' => ['required', 'string', 'max:255'],
            'borrower_email' => ['nullable', 'email', 'max:255'],
            'borrow_date' => ['required', 'date'],
            'due_date' => ['required', 'date', 'after_or_equal:borrow_date'],
            'status' => ['required', Rule::in(['Borrowed', 'Returned'])],
        ]);

        DB::transaction(function () use ($validated) {
            $book = Book::query()->lockForUpdate()->findOrFail($validated['book_id']);

            if ($validated['status'] === 'Borrowed') {
                if ($book->copies_available < 1) {
                    throw ValidationException::withMessages([
                        'book_id' => 'No available copies of this book.',
                    ]);
                }

                $book->decrement('copies_available');
            }

            $validated['return_date'] = $validated['status'] === 'Returned'
                ? now()->toDateString()
                : null;

            Borrowing::create($validated);
        });

        return redirect()->route('borrowings.index')->with('success', 'Borrowing record created.');
    }

    public function show(Borrowing $borrowing)
    {
        $borrowing->load('book');
        return view('borrowings.show', compact('borrowing'));
    }

    public function edit(Borrowing $borrowing)
    {
        $books = Book::orderBy('title')->get();
        return view('borrowings.edit', compact('borrowing', 'books'));
    }

    public function update(Request $request, Borrowing $borrowing)
    {
        $validated = $request->validate([
            'book_id' => ['required', 'exists:books,id'],
            'borrower_name' => ['required', 'string', 'max:255'],
            'borrower_email' => ['nullable', 'email', 'max:255'],
            'borrow_date' => ['required', 'date'],
            'due_date' => ['required', 'date', 'after_or_equal:borrow_date'],
            'status' => ['required', Rule::in(['Borrowed', 'Returned'])],
        ]);

        DB::transaction(function () use ($validated, $borrowing) {
            $current = Borrowing::query()->lockForUpdate()->findOrFail($borrowing->id);

            // Lock both books in a consistent order to reduce deadlock risk.
            $bookIds = collect([$current->book_id, (int) $validated['book_id']])
                ->unique()
                ->sort()
                ->values();

            $lockedBooks = Book::query()
                ->whereIn('id', $bookIds)
                ->orderBy('id')
                ->lockForUpdate()
                ->get()
                ->keyBy('id');

            $oldBook = $lockedBooks->get($current->book_id);
            $newBook = $lockedBooks->get((int) $validated['book_id']);

            if (! $oldBook || ! $newBook) {
                throw (new ModelNotFoundException())->setModel(Book::class);
            }

            $wasBorrowed = $current->status === 'Borrowed';
            $willBeBorrowed = $validated['status'] === 'Borrowed';
            $bookChanged = (int) $current->book_id !== (int) $newBook->id;

            $needsNewCopy = $willBeBorrowed && (! $wasBorrowed || $bookChanged);

            // Check availability before returning the previous copy or saving changes.
            if ($needsNewCopy && $newBook->copies_available < 1) {
                throw ValidationException::withMessages([
                    'book_id' => 'No available copies of the selected book.',
                ]);
            }

            if ($wasBorrowed && (! $willBeBorrowed || $bookChanged)) {
                $oldBook->increment('copies_available');
            }

            if ($needsNewCopy) {
                $newBook->decrement('copies_available');
            }

            $validated['return_date'] = $willBeBorrowed
                ? null
                : ($current->return_date ?? now()->toDateString());

            $current->update($validated);
        });

        return redirect()->route('borrowings.index')->with('success', 'Borrowing record updated.');
    }

    public function destroy(Borrowing $borrowing)
    {
        if (auth()->user()->role !== 'Admin') {
            abort(403, 'Only Admin users can delete records.');
        }

        DB::transaction(function () use ($borrowing) {
            $current = Borrowing::query()->lockForUpdate()->findOrFail($borrowing->id);

            if ($current->status === 'Borrowed') {
                $book = Book::query()->lockForUpdate()->findOrFail($current->book_id);
                $book->increment('copies_available');
            }

            $current->delete();
        });

        return redirect()->route('borrowings.index')->with('success', 'Borrowing record deleted.');
    }
}
