@extends('layouts.library')
@section('title', 'Borrowings')
@section('content')
<div class="mb-6 flex flex-wrap items-center justify-between gap-3">
    <div><h1 class="text-3xl font-bold">Borrowings</h1><p class="text-slate-500">Transaction module — Member 3</p></div>
    <a href="{{ route('borrowings.create') }}" class="rounded bg-emerald-600 px-4 py-2 text-white">+ Record Borrowing</a>
</div>
<form method="GET" class="mb-4 flex gap-2">
    <input name="search" value="{{ $search }}" placeholder="Search borrower or book..." class="w-full max-w-md rounded border-slate-300">
    <button class="rounded bg-slate-800 px-4 py-2 text-white">Search</button>
    <a href="{{ route('borrowings.index') }}" class="rounded bg-slate-200 px-4 py-2">Clear</a>
</form>
<div class="overflow-x-auto rounded-xl bg-white shadow-sm">
<table class="w-full text-left text-sm">
<thead class="bg-slate-50"><tr><th class="p-3">Borrower</th><th class="p-3">Book</th><th class="p-3">Borrowed</th><th class="p-3">Due</th><th class="p-3">Status</th><th class="p-3">Actions</th></tr></thead>
<tbody>
@forelse($borrowings as $borrowing)
<tr class="border-t">
<td class="p-3">{{ $borrowing->borrower_name }}</td><td class="p-3">{{ $borrowing->book->title }}</td><td class="p-3">{{ $borrowing->borrow_date->format('M d, Y') }}</td><td class="p-3">{{ $borrowing->due_date->format('M d, Y') }}</td>
<td class="p-3"><span class="rounded px-2 py-1 {{ $borrowing->status === 'Returned' ? 'bg-green-100 text-green-800' : 'bg-amber-100 text-amber-800' }}">{{ $borrowing->status }}</span></td>
<td class="p-3"><div class="flex flex-wrap gap-2"><a class="text-indigo-600" href="{{ route('borrowings.show', $borrowing) }}">View</a><a class="text-amber-600" href="{{ route('borrowings.edit', $borrowing) }}">Edit</a>
@if(auth()->user()->role === 'Admin')<form method="POST" action="{{ route('borrowings.destroy', $borrowing) }}" data-confirm-delete>@csrf @method('DELETE')<button class="text-red-600">Delete</button></form>@endif
</div></td></tr>
@empty<tr><td colspan="6" class="p-6 text-center text-slate-500">No borrowing records found.</td></tr>@endforelse
</tbody></table></div>
<div class="mt-4">{{ $borrowings->links() }}</div>
@endsection
@php
    $isOverdue = $borrowing->status !== 'Returned'
        && $borrowing->due_date->isPast()
        && !$borrowing->due_date->isToday();
@endphp