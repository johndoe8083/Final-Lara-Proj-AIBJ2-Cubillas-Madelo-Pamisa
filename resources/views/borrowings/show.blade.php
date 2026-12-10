@extends('layouts.library')
@section('title', 'Borrowing Details')
@section('content')
<div class="mb-5 flex items-center justify-between"><h1 class="text-3xl font-bold">Borrowing Details</h1><a href="{{ route('borrowings.index') }}" class="text-indigo-600">Back to borrowings</a></div>
<div class="rounded-xl bg-white p-6 shadow-sm"><dl class="grid gap-4 md:grid-cols-2">
<div><dt class="text-sm text-slate-500">Linked user account</dt><dd class="font-semibold">{{ $borrowing->user->name ?? 'No user linked (legacy record)' }}</dd></div>
@foreach(['borrower_name'=>'Borrower name','borrower_contact_number'=>'Contact number','borrower_email'=>'Email'] as $field=>$label)<div><dt class="text-sm text-slate-500">{{ $label }}</dt><dd class="font-semibold">{{ $borrowing->$field ?? '—' }}</dd></div>@endforeach
<div><dt class="text-sm text-slate-500">Book</dt><dd class="font-semibold">{{ $borrowing->book->title }}</dd></div><div><dt class="text-sm text-slate-500">Book serial number</dt><dd class="font-mono font-semibold">{{ $borrowing->copy->serial_number ?? 'Legacy copy' }}</dd></div>
<div><dt class="text-sm text-slate-500">Status</dt><dd class="font-semibold">{{ $borrowing->status }}</dd></div><div><dt class="text-sm text-slate-500">Borrow date</dt><dd class="font-semibold">{{ $borrowing->borrow_date->format('M d, Y') }}</dd></div><div><dt class="text-sm text-slate-500">Due date (deadline)</dt><dd class="font-semibold">{{ $borrowing->due_date->format('M d, Y') }}</dd></div><div><dt class="text-sm text-slate-500">Actual return date</dt><dd class="font-semibold">{{ $borrowing->return_date?->format('M d, Y') ?? 'Not returned' }}</dd></div>
<div><dt class="text-sm text-slate-500">Returned by</dt><dd class="font-semibold">{{ $borrowing->returned_by ?? '—' }}</dd></div><div><dt class="text-sm text-slate-500">Return acknowledged by</dt><dd class="font-semibold">{{ $borrowing->acknowledger->name ?? '—' }}</dd></div><div><dt class="text-sm text-slate-500">Record processed by</dt><dd class="font-semibold">{{ $borrowing->creator->name ?? '—' }}</dd></div>
</dl></div>
@endsection
