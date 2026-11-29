@extends('layouts.library')
@section('title', 'Book Details')
@section('content')
<div class="mb-5 flex items-center justify-between"><h1 class="text-3xl font-bold">Book Details</h1><a href="{{ route('books.index') }}" class="text-indigo-600">Back to books</a></div>
<div class="rounded-xl bg-white p-6 shadow-sm">
<dl class="grid gap-4 md:grid-cols-2">
@foreach (['title'=>'Title','author'=>'Author','isbn'=>'ISBN','category'=>'Category','publisher'=>'Publisher','publication_year'=>'Publication Year','copies_total'=>'Total Copies','copies_available'=>'Available Copies'] as $field=>$label)
<div><dt class="text-sm text-slate-500">{{ $label }}</dt><dd class="font-semibold">{{ $book->$field ?? '—' }}</dd></div>
@endforeach
</dl>
</div>
@endsection
