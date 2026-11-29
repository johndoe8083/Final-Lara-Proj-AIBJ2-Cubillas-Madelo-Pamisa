@extends('layouts.library')
@section('title', 'Edit Borrowing')
@section('content')
<h1 class="mb-6 text-3xl font-bold">Edit Borrowing</h1>
<form method="POST" action="{{ route('borrowings.update', $borrowing) }}" class="rounded-xl bg-white p-6 shadow-sm">@csrf @method('PUT')
@include('borrowings._form')
</form>
@endsection
