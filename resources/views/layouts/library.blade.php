<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Dashboard') | LibraryMS</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @stack('head')
    <style>[x-cloak] { display: none !important; }</style>
</head>
<body class="min-h-screen bg-slate-100 text-slate-800">
    <nav x-data="{ open: false }" class="sticky top-0 z-40 bg-slate-900 text-white shadow-lg">
        <div class="mx-auto flex max-w-7xl items-center justify-between px-4 py-3 sm:px-6">
            <a href="{{ route('dashboard') }}" class="flex items-center gap-2 text-lg font-bold tracking-wide">
                <span class="text-2xl">📚</span><span>Library<span class="text-amber-300">MS</span></span>
            </a>

            <div class="hidden items-center gap-2 md:flex">
                <a href="{{ route('dashboard') }}"
                   class="rounded-lg px-4 py-2 text-sm font-medium transition {{ request()->routeIs('dashboard') ? 'bg-slate-700 text-amber-300' : 'text-slate-200 hover:bg-slate-800 hover:text-white' }}">
                    Dashboard
                </a>
                <a href="{{ route('books.index') }}"
                   class="rounded-lg px-4 py-2 text-sm font-medium transition {{ request()->routeIs('books.*') ? 'bg-slate-700 text-amber-300' : 'text-slate-200 hover:bg-slate-800 hover:text-white' }}">
                    Books
                </a>
                <a href="{{ route('borrowings.index') }}"
                   class="rounded-lg px-4 py-2 text-sm font-medium transition {{ request()->routeIs('borrowings.*') ? 'bg-slate-700 text-amber-300' : 'text-slate-200 hover:bg-slate-800 hover:text-white' }}">
                    Borrowings
                </a>
            </div>

            <div class="hidden items-center gap-3 md:flex">
                <div class="text-right">
                    <p class="text-sm font-semibold">{{ auth()->user()->name }}</p>
                    <p class="text-xs text-slate-400">{{ auth()->user()->role ?? 'Staff' }}</p>
                </div>
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="rounded-lg border border-slate-600 px-3 py-2 text-sm hover:bg-slate-800">Log out</button>
                </form>
            </div>

            <button type="button" @click="open = !open" class="rounded-lg p-2 hover:bg-slate-800 md:hidden" aria-label="Toggle navigation" :aria-expanded="open.toString()">
                <svg x-show="!open" class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"/></svg>
                <svg x-show="open" x-cloak class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
            </button>
        </div>

        <div x-show="open" x-cloak x-transition class="border-t border-slate-700 px-4 pb-4 pt-2 md:hidden">
            <div class="space-y-1">
                <a href="{{ route('dashboard') }}" class="block rounded-lg px-3 py-2 {{ request()->routeIs('dashboard') ? 'bg-slate-700 text-amber-300' : 'text-slate-200 hover:bg-slate-800' }}">Dashboard</a>
                <a href="{{ route('books.index') }}" class="block rounded-lg px-3 py-2 {{ request()->routeIs('books.*') ? 'bg-slate-700 text-amber-300' : 'text-slate-200 hover:bg-slate-800' }}">Books</a>
                <a href="{{ route('borrowings.index') }}" class="block rounded-lg px-3 py-2 {{ request()->routeIs('borrowings.*') ? 'bg-slate-700 text-amber-300' : 'text-slate-200 hover:bg-slate-800' }}">Borrowings</a>
            </div>
            <div class="mt-3 flex items-center justify-between border-t border-slate-700 pt-3">
                <div><p class="text-sm font-semibold">{{ auth()->user()->name }}</p><p class="text-xs text-slate-400">{{ auth()->user()->role ?? 'Staff' }}</p></div>
                <form method="POST" action="{{ route('logout') }}">@csrf
                    <button type="submit" class="rounded-lg border border-slate-600 px-3 py-2 text-sm hover:bg-slate-800">Log out</button>
                </form>
            </div>
        </div>
    </nav>

    <main class="mx-auto max-w-7xl px-4 py-8 sm:px-6">
        @if (session('success'))
            <div role="status" class="mb-5 rounded-lg border border-green-200 bg-green-50 p-3 text-green-800">{{ session('success') }}</div>
        @endif
        @if (session('error'))
            <div role="alert" class="mb-5 rounded-lg border border-red-200 bg-red-50 p-3 text-red-800">{{ session('error') }}</div>
        @endif
        @if ($errors->any())
            <div role="alert" class="mb-5 rounded-lg border border-red-200 bg-red-50 p-3 text-red-800">
                <p class="font-semibold">Please correct the following:</p>
                <ul class="list-inside list-disc">@foreach ($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul>
            </div>
        @endif
        @yield('content')
    </main>

    <footer class="mt-10 border-t border-slate-200 bg-white py-5 text-center text-xs text-slate-500">
        Library Management System · Laravel
    </footer>

    <script>
        document.addEventListener('submit', function (event) {
            if (event.target.matches('[data-confirm-delete]') &&
                !confirm('Are you sure you want to delete this record?')) {
                event.preventDefault();
            }
        });
    </script>
    @stack('scripts')
</body>
</html>
