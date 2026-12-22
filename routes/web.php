<?php

use App\Http\Controllers\DashboardController;
use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;

Route::redirect('/', '/dashboard');

Route::get('/dashboard', DashboardController::class)
    ->middleware('auth')
    ->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])
        ->middleware('can:delete-records')
        ->name('profile.destroy');

    // Member 2: catalog and library member management.
    Route::resource('book-categories', \App\Http\Controllers\BookCategoryController::class)->except(['show', 'destroy']);
    Route::resource('books', \App\Http\Controllers\BookController::class)->except(['show', 'destroy']);
    Route::resource('member-types', \App\Http\Controllers\MemberTypeController::class)->except(['show', 'destroy']);
    Route::resource('library-members', \App\Http\Controllers\LibraryMemberController::class)->except(['show', 'destroy']);

    Route::middleware('can:delete-records')->group(function () {
        Route::delete('book-categories/{book_category}', [\App\Http\Controllers\BookCategoryController::class, 'destroy'])->name('book-categories.destroy');
        Route::delete('books/{book}', [\App\Http\Controllers\BookController::class, 'destroy'])->name('books.destroy');
        Route::delete('member-types/{member_type}', [\App\Http\Controllers\MemberTypeController::class, 'destroy'])->name('member-types.destroy');
        Route::delete('library-members/{library_member}', [\App\Http\Controllers\LibraryMemberController::class, 'destroy'])->name('library-members.destroy');
    });
});

require __DIR__.'/auth.php';
