@extends('layouts.library')
@section('title', 'Dashboard')

@section('content')
<div class="mb-7 flex flex-wrap items-end justify-between gap-4">
    <div>
        <p class="mb-1 text-sm font-semibold uppercase tracking-wider text-indigo-600">Library overview</p>
        <h1 class="text-3xl font-bold text-slate-900">Dashboard</h1>
        <p class="mt-1 text-slate-500">Welcome back, {{ auth()->user()->name }}. Here's the current library activity.</p>
    </div>
    <div class="rounded-lg bg-white px-4 py-2 text-sm shadow-sm">
        <span class="text-slate-500">Signed in as</span>
        <span class="ml-1 font-semibold text-slate-800">{{ auth()->user()->role ?? 'Staff' }}</span>
    </div>
</div>

<div class="grid gap-4 sm:grid-cols-2 xl:grid-cols-4">
    <div class="rounded-xl border border-slate-200 bg-white p-5 shadow-sm">
        <p class="text-sm font-medium text-slate-500">Total book titles</p>
        <p class="mt-2 text-3xl font-bold text-slate-900">{{ number_format($totalBooks) }}</p>
        <p class="mt-1 text-xs text-slate-400">Registered in the library</p>
    </div>
    <div class="rounded-xl border border-blue-100 bg-white p-5 shadow-sm">
        <p class="text-sm font-medium text-slate-500">Currently borrowed</p>
        <p class="mt-2 text-3xl font-bold text-blue-700">{{ number_format($activeBorrowings) }}</p>
        <p class="mt-1 text-xs text-slate-400">Active borrowing records</p>
    </div>
    <div class="rounded-xl border border-amber-100 bg-white p-5 shadow-sm">
        <p class="text-sm font-medium text-slate-500">Overdue</p>
        <p class="mt-2 text-3xl font-bold text-amber-600">{{ number_format($overdueBorrowings) }}</p>
        <p class="mt-1 text-xs text-slate-400">Past their due date</p>
    </div>
    <div class="rounded-xl border border-green-100 bg-white p-5 shadow-sm">
        <p class="text-sm font-medium text-slate-500">Returned</p>
        <p class="mt-2 text-3xl font-bold text-green-700">{{ number_format($returnedBorrowings) }}</p>
        <p class="mt-1 text-xs text-slate-400">Completed borrowing records</p>
    </div>
</div>

<div class="mt-6 grid gap-6 lg:grid-cols-3">
    <section class="rounded-xl border border-slate-200 bg-white p-5 shadow-sm lg:col-span-2">
        <div class="mb-4">
            <h2 class="text-lg font-semibold text-slate-900">Borrowing activity</h2>
            <p class="text-sm text-slate-500">Number of borrowing records per month in {{ now()->year }}</p>
        </div>
        <div class="relative h-72">
            <canvas id="borrowingsChart" role="img" aria-label="Bar chart showing monthly borrowing records"></canvas>
        </div>
    </section>

    <section class="rounded-xl border border-slate-200 bg-white p-5 shadow-sm">
        <h2 class="text-lg font-semibold text-slate-900">Quick navigation</h2>
        <p class="mt-1 text-sm text-slate-500">Go directly to a library module.</p>
        <div class="mt-5 space-y-3">
            <a href="{{ route('books.index') }}" class="flex items-center justify-between rounded-lg border border-slate-200 p-4 transition hover:border-indigo-300 hover:bg-indigo-50">
                <span><span class="block font-semibold text-slate-800">Book management</span><span class="text-xs text-slate-500">Add, view, and update books</span></span>
                <span class="text-xl text-indigo-600">→</span>
            </a>
            <a href="{{ route('borrowings.index') }}" class="flex items-center justify-between rounded-lg border border-slate-200 p-4 transition hover:border-emerald-300 hover:bg-emerald-50">
                <span><span class="block font-semibold text-slate-800">Borrowing records</span><span class="text-xs text-slate-500">Track borrowed and returned books</span></span>
                <span class="text-xl text-emerald-600">→</span>
            </a>
        </div>
    </section>
</div>
@endsection

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
document.addEventListener('DOMContentLoaded', function () {
    const chartElement = document.getElementById('borrowingsChart');

    if (chartElement && window.Chart) {
        new Chart(chartElement, {
            type: 'bar',
            data: {
                labels: @json($chartLabels),
                datasets: [{
                    label: 'Borrowing records',
                    data: @json($chartValues),
                    backgroundColor: 'rgba(79, 70, 229, 0.75)',
                    borderColor: 'rgb(67, 56, 202)',
                    borderWidth: 1,
                    borderRadius: 6
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                scales: {
                    y: {
                        beginAtZero: true,
                        ticks: { precision: 0 }
                    }
                },
                plugins: {
                    legend: { display: true, position: 'bottom' }
                }
            }
        });
    }
});
</script>
@endpush
