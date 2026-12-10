@extends('layouts.library')
@section('title', 'Books')
@section('content')
<div class="mb-6 flex flex-wrap items-center justify-between gap-3">
    <div><h1 class="text-3xl font-bold">Books</h1><p class="text-slate-500">Main records module — Member 2</p></div>
    <a href="{{ route('books.create') }}" class="rounded bg-indigo-600 px-4 py-2 text-white">+ Add Book</a>
</div>
<form method="GET" class="mb-4 flex gap-2">
    <input name="search" value="{{ $search }}" placeholder="Search title, author, ISBN..." class="w-full max-w-md rounded border-slate-300">
    <button class="rounded bg-slate-800 px-4 py-2 text-white">Search</button>
    <a href="{{ route('books.index') }}" class="rounded bg-slate-200 px-4 py-2">Clear</a>
</form>
<div class="overflow-x-auto rounded-xl bg-white shadow-sm">
<table class="w-full text-left text-sm">
<thead class="bg-slate-50"><tr><th class="p-3">Title</th><th class="p-3">Author</th><th class="p-3">ISBN</th><th class="p-3">Copies available</th><th class="p-3">Actions</th></tr></thead>
<tbody>
@forelse ($books as $book)
<tr class="border-t">
<td class="p-3 font-medium">{{ $book->title }}</td><td class="p-3">{{ $book->author }}</td><td class="p-3">{{ $book->isbn }}</td><td class="p-3">{{ $book->copies()->where('status', 'Available')->count() }} / {{ $book->copies_total }}</td>
<td class="p-3"><div class="flex flex-wrap gap-2">
<a class="text-indigo-600" href="{{ route('books.show', $book) }}">View</a>
<a class="text-amber-600" href="{{ route('books.edit', $book) }}">Edit</a>
@if(auth()->user()->role === 'Admin')
<form method="POST" action="{{ route('books.destroy', $book) }}" data-confirm-delete>@csrf @method('DELETE')<button class="text-red-600">Delete</button></form>
@endif
</div></td></tr>
@empty
<tr><td colspan="5" class="p-6 text-center text-slate-500">No books found.</td></tr>
@endforelse
</tbody></table></div>
<div class="mt-4">{{ $books->links() }}</div>
@endsection
