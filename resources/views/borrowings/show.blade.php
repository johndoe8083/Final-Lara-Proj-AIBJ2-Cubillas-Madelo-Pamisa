@extends('layouts.library')
@section('title', 'Borrowing Details')
@section('content')
<div class="mb-5 flex items-center justify-between"><h1 class="text-3xl font-bold">Borrowing Details</h1><a href="{{ route('borrowings.index') }}" class="text-indigo-600">Back to borrowings</a></div>
<div class="rounded-xl bg-white p-6 shadow-sm">
<dl class="grid gap-4 md:grid-cols-2">
<div><dt class="text-sm text-slate-500">Borrower</dt><dd class="font-semibold">{{ $borrowing->borrower_name }}</dd></div>
<div><dt class="text-sm text-slate-500">Email</dt><dd class="font-semibold">{{ $borrowing->borrower_email ?? '—' }}</dd></div>
<div><dt class="text-sm text-slate-500">Book</dt><dd class="font-semibold">{{ $borrowing->book->title }}</dd></div>
<div><dt class="text-sm text-slate-500">Status</dt><dd class="font-semibold">{{ $borrowing->status }}</dd></div>
<div><dt class="text-sm text-slate-500">Borrow date</dt><dd class="font-semibold">{{ $borrowing->borrow_date->format('M d, Y') }}</dd></div>
<div><dt class="text-sm text-slate-500">Due date</dt><dd class="font-semibold">{{ $borrowing->due_date->format('M d, Y') }}</dd></div>
<div><dt class="text-sm text-slate-500">Return date</dt><dd class="font-semibold">{{ $borrowing->return_date?->format('M d, Y') ?? 'Not returned' }}</dd></div>
</dl>
</div>
@endsection
