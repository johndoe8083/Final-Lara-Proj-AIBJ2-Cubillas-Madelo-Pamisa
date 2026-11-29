<?php

use App\Http\Controllers\BookController;
use App\Http\Controllers\BorrowingController;
use App\Http\Controllers\DashboardController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return auth()->check()
        ? redirect()->route('dashboard')
        : redirect()->route('login');
});

Route::middleware(['auth'])->group(function () {
    Route::get('/dashboard', DashboardController::class)->name('dashboard');

    // Staff and Admin can view, create, and update records.
    // Only Admin can delete records.
    Route::resource('books', BookController::class)->except(['destroy']);
    Route::delete('/books/{book}', [BookController::class, 'destroy'])
        ->middleware('admin')->name('books.destroy');

    Route::resource('borrowings', BorrowingController::class)->except(['destroy']);
    Route::delete('/borrowings/{borrowing}', [BorrowingController::class, 'destroy'])
        ->middleware('admin')->name('borrowings.destroy');
});

require __DIR__.'/auth.php';
