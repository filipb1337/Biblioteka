<?php

use App\Http\Controllers\BookController;
use App\Http\Controllers\BorrowedBookController;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;

Route::get('/', [BookController::class, 'index'])->name('books.index');

Auth::routes();

Route::middleware('auth')->group(function () {
    Route::get('/moje-ksiazki', [BorrowedBookController::class, 'index'])
        ->name('borrowed.index');

    Route::post('/ksiazki/{book}/wypozycz', [BorrowedBookController::class, 'store'])
        ->name('borrowed.store');

    Route::delete('/ksiazki/{book}/zwroc', [BorrowedBookController::class, 'destroy'])
        ->name('borrowed.destroy');
});

Route::redirect('/home', '/');