@extends('layouts.library')
@section('title', 'Book Details')
@section('content')
<div class="mb-5 flex items-center justify-between"><h1 class="text-3xl font-bold">Book Details</h1><a href="{{ route('books.index') }}" class="text-indigo-600">Back to books</a></div>
<div class="rounded-xl bg-white p-6 shadow-sm">
<dl class="grid gap-4 md:grid-cols-2">
@foreach (['title'=>'Title','author'=>'Author','isbn'=>'ISBN','category'=>'Category','publisher'=>'Publisher','publication_year'=>'Publication Year','copies_total'=>'Total Copies'] as $field=>$label)
<div><dt class="text-sm text-slate-500">{{ $label }}</dt><dd class="font-semibold">{{ $book->$field ?? '—' }}</dd></div>
@endforeach
<div><dt class="text-sm text-slate-500">Available Copies</dt><dd class="font-semibold">{{ $book->copies->where('status','Available')->count() }}</dd></div>
</dl>
<h2 class="mt-8 mb-3 text-xl font-semibold">Individual book copies / serial numbers</h2>
<div class="overflow-x-auto"><table class="w-full text-left text-sm"><thead class="bg-slate-50"><tr><th class="p-3">Serial number</th><th class="p-3">Copy status</th></tr></thead><tbody>
@forelse($book->copies as $copy)<tr class="border-t"><td class="p-3 font-mono">{{ $copy->serial_number }}</td><td class="p-3">{{ $copy->status }}</td></tr>@empty<tr><td colspan="2" class="p-3">No copies recorded.</td></tr>@endforelse
</tbody></table></div>
</div>
@endsection
