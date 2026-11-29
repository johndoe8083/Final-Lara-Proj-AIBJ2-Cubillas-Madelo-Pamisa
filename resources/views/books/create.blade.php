@extends('layouts.library')
@section('title', 'Add Book')
@section('content')
<h1 class="mb-6 text-3xl font-bold">Add Book</h1>
<form method="POST" action="{{ route('books.store') }}" class="rounded-xl bg-white p-6 shadow-sm">@csrf
@include('books._form')
</form>
@endsection
