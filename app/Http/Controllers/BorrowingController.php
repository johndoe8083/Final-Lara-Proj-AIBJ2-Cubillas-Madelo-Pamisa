<?php

namespace App\Http\Controllers;

use App\Models\Book;
use App\Models\BookCopy;
use App\Models\Borrowing;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;

class BorrowingController extends Controller
{
    public function index(Request $request)
    {
        $search = $request->string('search')->toString();
        $borrowings = Borrowing::with(['user','book','copy','creator','acknowledger'])
            ->when($search, fn ($q) => $q->where(fn ($sub) => $sub->where('borrower_name','like',"%{$search}%")
                ->orWhereHas('book',fn($b)=>$b->where('title','like',"%{$search}%"))))
            ->latest()->paginate(10)->withQueryString();
        return view('borrowings.index', compact('borrowings','search'));
    }

    public function create()
    {
        $copies = BookCopy::with('book')->where('status','Available')->orderBy('serial_number')->get();
        return view('borrowings.create', ['borrowing'=>new Borrowing(),'copies'=>$copies,'users'=>User::orderBy('name')->get()]);
    }

    public function store(Request $request)
    {
        $data = $this->validated($request);
        DB::transaction(function () use ($data) {
            $borrower = User::findOrFail($data['user_id']);
            $data['borrower_name'] = $borrower->name;
            $data['borrower_email'] = $borrower->email;
            $data['borrower_contact_number'] = $borrower->contact_number;
            $copy = BookCopy::whereKey($data['book_copy_id'])->lockForUpdate()->firstOrFail();
            if ($copy->status !== 'Available') throw ValidationException::withMessages(['book_copy_id'=>'This copy is no longer available. Refresh and choose another copy.']);
            $data['book_id'] = $copy->book_id;
            $data['created_by'] = auth()->id();
            $data['status'] = 'Borrowed';
            unset($data['return_date'], $data['returned_by']);
            Borrowing::create($data);
            $copy->update(['status'=>'Borrowed']);
            $copy->book->update(['copies_available'=>$copy->book->copies()->where('status','Available')->count()]);
        });
        return redirect()->route('borrowings.index')->with('success','Borrowing record created.');
    }

    public function show(Borrowing $borrowing)
    {
        $borrowing->load(['user','book','copy','creator','acknowledger']);
        return view('borrowings.show', compact('borrowing'));
    }

    public function edit(Borrowing $borrowing)
    {
        $copies = BookCopy::with('book')->where(function($q) use ($borrowing) {
            $q->where('status','Available')->orWhere('id',$borrowing->book_copy_id);
        })->orderBy('serial_number')->get();
        $users = User::orderBy('name')->get();
        return view('borrowings.edit', compact('borrowing','copies','users'));
    }

    public function update(Request $request, Borrowing $borrowing)
    {
        $data = $this->validated($request, $borrowing);
        DB::transaction(function () use ($data,$borrowing) {
            $borrower = User::findOrFail($data['user_id']);
            $data['borrower_name'] = $borrower->name;
            $data['borrower_email'] = $borrower->email;
            $data['borrower_contact_number'] = $borrower->contact_number;
            $record = Borrowing::whereKey($borrowing->id)->lockForUpdate()->firstOrFail();
            $oldCopy = BookCopy::whereKey($record->book_copy_id)->lockForUpdate()->firstOrFail();
            $newCopy = BookCopy::whereKey($data['book_copy_id'])->lockForUpdate()->firstOrFail();
            $wasBorrowed = $record->status === 'Borrowed';
            $willBeBorrowed = $data['status'] === 'Borrowed';
            if ($willBeBorrowed && $newCopy->id !== $oldCopy->id && $newCopy->status !== 'Available') {
                throw ValidationException::withMessages(['book_copy_id'=>'This copy is not available.']);
            }
            if ($wasBorrowed) $oldCopy->update(['status'=>'Available']);
            if ($willBeBorrowed) $newCopy->update(['status'=>'Borrowed']);
            $data['book_id'] = $newCopy->book_id;
            if ($willBeBorrowed) {
                $data['return_date'] = null; $data['returned_by'] = null; $data['acknowledged_by'] = null;
            } else {
                $data['return_date'] = $data['return_date'] ?? now()->toDateString();
                $data['acknowledged_by'] = auth()->id();
            }
            $record->update($data);
            foreach ([$oldCopy->book_id,$newCopy->book_id] as $bookId) {
                $book = Book::find($bookId);
                if ($book) $book->update(['copies_available'=>$book->copies()->where('status','Available')->count()]);
            }
        });
        return redirect()->route('borrowings.index')->with('success','Borrowing record updated.');
    }

    private function validated(Request $request, ?Borrowing $borrowing = null): array
    {
        return $request->validate([
            'user_id'=>['required','exists:users,id'],
            'book_copy_id'=>['required','exists:book_copies,id'],
            'borrow_date'=>['required','date'],
            'due_date'=>['required','date','after_or_equal:borrow_date'],
            'status'=>['required',Rule::in(['Borrowed','Returned'])],
            'return_date'=>['nullable','date','after_or_equal:borrow_date'],
            'returned_by'=>[Rule::requiredIf($request->input('status') === 'Returned'),'nullable','string','max:255'],
        ]);
    }

    public function destroy(Borrowing $borrowing)
    {
        if (auth()->user()->role !== 'Admin') abort(403, 'Only Admin users can delete records.');
        DB::transaction(function () use ($borrowing) {
            $record = Borrowing::whereKey($borrowing->id)->lockForUpdate()->firstOrFail();
            if ($record->status === 'Borrowed' && $record->book_copy_id) {
                $copy = BookCopy::whereKey($record->book_copy_id)->lockForUpdate()->first();
                if ($copy) { $copy->update(['status'=>'Available']); $copy->book->update(['copies_available'=>$copy->book->copies()->where('status','Available')->count()]); }
            }
            $record->delete();
        });
        return redirect()->route('borrowings.index')->with('success','Borrowing record deleted.');
    }
}
