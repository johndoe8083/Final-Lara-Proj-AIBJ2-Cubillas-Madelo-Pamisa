@extends('layouts.library')
@section('title', 'Edit Book')
@section('content')
<h1 class="mb-6 text-3xl font-bold">Edit Book</h1>
<form method="POST" action="{{ route('books.update', $book) }}" class="rounded-xl bg-white p-6 shadow-sm">@csrf @method('PUT')
@include('books._form')
</form>
@endsection
