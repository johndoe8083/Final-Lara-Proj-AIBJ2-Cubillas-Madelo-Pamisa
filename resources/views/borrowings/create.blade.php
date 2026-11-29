@extends('layouts.library')
@section('title', 'Record Borrowing')
@section('content')
<h1 class="mb-6 text-3xl font-bold">Record Borrowing</h1>
<form method="POST" action="{{ route('borrowings.store') }}" class="rounded-xl bg-white p-6 shadow-sm">@csrf
@include('borrowings._form')
</form>
@endsection
