<?php

namespace App\Http\Controllers;

use App\Models\Book;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;

class BookController extends Controller
{
    public function index(Request $request)
    {
        $search = $request->string('search')->toString();
        $books = Book::query()->withCount(['copies as copies_available' => fn ($q) => $q->where('status', 'Available')])
            ->when($search, fn ($query) => $query->where(fn ($q) => $q->where('title', 'like', "%{$search}%")
                ->orWhere('author', 'like', "%{$search}%")->orWhere('isbn', 'like', "%{$search}%")))
            ->latest()->paginate(10)->withQueryString();
        return view('books.index', compact('books', 'search'));
    }

    public function create() { return view('books.create', ['book' => new Book()]); }

    public function store(Request $request)
    {
        $data = $this->validated($request);
        DB::transaction(function () use ($data) {
            $total = (int) $data['copies_total']; unset($data['copies_total'], $data['copies_available']);
            $book = Book::create($data + ['copies_total' => $total, 'copies_available' => $total]);
            $this->addCopies($book, $total);
        });
        return redirect()->route('books.index')->with('success', 'Book and individual copies added successfully.');
    }

    public function show(Book $book) { $book->load('copies'); return view('books.show', compact('book')); }
    public function edit(Book $book) { return view('books.edit', compact('book')); }

    public function update(Request $request, Book $book)
    {
        $data = $this->validated($request, $book);
        DB::transaction(function () use ($data, $book) {
            $total = (int) $data['copies_total']; unset($data['copies_total'], $data['copies_available']);
            $borrowed = $book->copies()->where('status', 'Borrowed')->count();
            if ($total < $borrowed) throw ValidationException::withMessages(['copies_total' => "Total copies cannot be less than {$borrowed} currently borrowed copies."]);
            $current = $book->copies()->count();
            if ($total > $current) $this->addCopies($book, $total - $current);
            elseif ($total < $current) $book->copies()->where('status', 'Available')->latest('id')->limit($current - $total)->delete();
            $book->update($data + ['copies_total' => $total, 'copies_available' => $total - $borrowed]);
        });
        return redirect()->route('books.index')->with('success', 'Book updated successfully.');
    }

    private function validated(Request $request, ?Book $book = null): array
    {
        return $request->validate([
            'title' => ['required','string','max:255'], 'author' => ['required','string','max:255'],
            'isbn' => ['required','string','max:50', Rule::unique('books','isbn')->ignore($book?->id)],
            'category' => ['required','string','max:100'], 'publisher' => ['nullable','string','max:255'],
            'publication_year' => ['nullable','integer','min:1000','max:'.(date('Y')+1)],
            'copies_total' => ['required','integer','min:0'],
        ]);
    }

    private function addCopies(Book $book, int $quantity): void
    {
        $lastSerial = $book->copies()->orderByDesc('id')->value('serial_number');
        $next = $lastSerial ? ((int) substr($lastSerial, -4)) + 1 : 1;
        for ($i = 0; $i < $quantity; $i++) {
            $serial = 'BK-'.str_pad((string)$book->id, 4, '0', STR_PAD_LEFT).'-'.str_pad((string)($next+$i), 4, '0', STR_PAD_LEFT);
            $book->copies()->create(['serial_number' => $serial, 'status' => 'Available']);
        }
    }

    public function destroy(Book $book)
    {
        if (auth()->user()->role !== 'Admin') abort(403, 'Only Admin users can delete records.');
        if ($book->borrowings()->exists()) return redirect()->route('books.index')->with('error', 'This book has borrowing records. You cannot delete it yet.');
        $book->delete();
        return redirect()->route('books.index')->with('success', 'Book deleted successfully.');
    }
}
