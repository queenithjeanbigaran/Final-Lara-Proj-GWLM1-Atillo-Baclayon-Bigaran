<?php

use App\Http\Controllers\BookCategoryController;
use App\Http\Controllers\BookController;
use App\Http\Controllers\BorrowingController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\FinePaymentController;
use App\Http\Controllers\LibraryMemberController;
use App\Http\Controllers\MemberTypeController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\ReservationController;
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
    Route::resource('book-categories', BookCategoryController::class)->except(['destroy']);
    Route::resource('books', BookController::class)->except(['destroy']);
    Route::resource('member-types', MemberTypeController::class)->except(['destroy']);
    Route::resource('library-members', LibraryMemberController::class)->except(['destroy']);

    // Member 3: Reservation Management.
    Route::resource('reservations', ReservationController::class)->except(['destroy']);

    // Member 3: borrowing and returning books.
    Route::resource('borrowings', BorrowingController::class)->except(['destroy']);
    Route::patch('borrowings/{borrowing}/return', [BorrowingController::class, 'returnBook'])
        ->name('borrowings.return');

    // Member 3: fine payment management.
    Route::resource('fine-payments', FinePaymentController::class)->except(['destroy']);

    Route::middleware('can:delete-records')->group(function () {
        Route::delete('book-categories/{book_category}', [BookCategoryController::class, 'destroy'])->name('book-categories.destroy');
        Route::delete('books/{book}', [BookController::class, 'destroy'])->name('books.destroy');
        Route::delete('member-types/{member_type}', [MemberTypeController::class, 'destroy'])->name('member-types.destroy');
        Route::delete('library-members/{library_member}', [LibraryMemberController::class, 'destroy'])->name('library-members.destroy');
        Route::delete('reservations/{reservation}', [ReservationController::class, 'destroy'])->name('reservations.destroy');
        Route::delete('borrowings/{borrowing}', [BorrowingController::class, 'destroy'])->name('borrowings.destroy');
        Route::delete('fine-payments/{fine_payment}', [FinePaymentController::class, 'destroy'])->name('fine-payments.destroy');
    });
});

require __DIR__.'/auth.php';
