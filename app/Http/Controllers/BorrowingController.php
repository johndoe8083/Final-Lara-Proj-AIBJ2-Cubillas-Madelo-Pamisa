<?php

namespace App\Http\Controllers;

use App\Models\Book;
use App\Models\Borrowing;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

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

        $book = Book::findOrFail($validated['book_id']);
        if ($validated['status'] === 'Borrowed' && $book->copies_available < 1) {
            return back()->withInput()->withErrors(['book_id' => 'No available copies of this book.']);
        }

        $validated['return_date'] = $validated['status'] === 'Returned' ? now()->toDateString() : null;
        $borrowing = Borrowing::create($validated);

        if ($borrowing->status === 'Borrowed') {
            $book->decrement('copies_available');
        }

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

        $oldBook = $borrowing->book;
        $newBook = Book::findOrFail($validated['book_id']);

        if ($borrowing->status === 'Borrowed' && $oldBook->id !== $newBook->id) {
            $oldBook->increment('copies_available');
        }

        if ($validated['status'] === 'Borrowed' &&
            ($borrowing->status !== 'Borrowed' || $oldBook->id !== $newBook->id) &&
            $newBook->copies_available < 1) {
            return back()->withInput()->withErrors(['book_id' => 'No available copies of this book.']);
        }

        if ($validated['status'] === 'Borrowed' &&
            ($borrowing->status !== 'Borrowed' || $oldBook->id !== $newBook->id)) {
            $newBook->decrement('copies_available');
        }

        if ($validated['status'] === 'Returned' && $borrowing->status === 'Borrowed') {
            $oldBook->increment('copies_available');
        }

        $validated['return_date'] = $validated['status'] === 'Returned'
            ? ($borrowing->return_date ?? now()->toDateString()) : null;

        $borrowing->update($validated);
        return redirect()->route('borrowings.index')->with('success', 'Borrowing record updated.');
    }

    public function destroy(Borrowing $borrowing)
    {
        if (auth()->user()->role !== 'Admin') {
            abort(403, 'Only Admin users can delete records.');
        }

        if ($borrowing->status === 'Borrowed') {
            $borrowing->book->increment('copies_available');
        }

        $borrowing->delete();
        return redirect()->route('borrowings.index')->with('success', 'Borrowing record deleted.');
    }
}
