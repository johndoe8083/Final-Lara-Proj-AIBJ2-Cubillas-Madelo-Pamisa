<div class="grid gap-4 md:grid-cols-2">
    <div><label class="block text-sm font-medium">Title</label><input name="title" value="{{ old('title', $book->title) }}" required class="mt-1 w-full rounded border-slate-300"></div>
    <div><label class="block text-sm font-medium">Author</label><input name="author" value="{{ old('author', $book->author) }}" required class="mt-1 w-full rounded border-slate-300"></div>
    <div><label class="block text-sm font-medium">ISBN</label><input name="isbn" value="{{ old('isbn', $book->isbn) }}" required class="mt-1 w-full rounded border-slate-300"></div>
    <div><label class="block text-sm font-medium">Category</label><input name="category" value="{{ old('category', $book->category) }}" required class="mt-1 w-full rounded border-slate-300"></div>
    <div><label class="block text-sm font-medium">Publisher</label><input name="publisher" value="{{ old('publisher', $book->publisher) }}" class="mt-1 w-full rounded border-slate-300"></div>
    <div><label class="block text-sm font-medium">Publication year</label><input type="number" name="publication_year" value="{{ old('publication_year', $book->publication_year) }}" class="mt-1 w-full rounded border-slate-300"></div>
    <div><label class="block text-sm font-medium">Total copies</label><input type="number" min="0" name="copies_total" value="{{ old('copies_total', $book->copies_total ?? 0) }}" required class="mt-1 w-full rounded border-slate-300"></div>
    <div><label class="block text-sm font-medium">Available copies</label><input type="number" min="0" name="copies_available" value="{{ old('copies_available', $book->copies_available ?? 0) }}" required class="mt-1 w-full rounded border-slate-300"></div>
</div>
<div class="mt-6 flex gap-3"><button class="rounded bg-indigo-600 px-4 py-2 text-white">Save Book</button><a href="{{ route('books.index') }}" class="rounded bg-slate-200 px-4 py-2">Cancel</a></div>
