<?php

use Illuminate\Support\Facades\Route;

use App\Http\Controllers\Auth\AuthenticatedSessionController;
use App\Http\Controllers\Auth\RegisteredUserController;
use App\Http\Controllers\BookController;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/books', BookController::class)
    ->name('books.index');

Route::get('/books/{book}', BookController::class)
    ->name('books.show');

Route::post('/books', BookController::class)
    ->name('books.store');

Route::put('/books/{book}', BookController::class)
    ->middleware('auth')
    ->name('books.update');

Route::delete('/books/{book}', BookController::class)
    ->middleware('auth')
    ->name('books.destroy');

Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthenticatedSessionController::class, 'create'])
        ->name('login');

    Route::post('/login', [AuthenticatedSessionController::class, 'store']);

    Route::get('/register', [RegisteredUserController::class, 'create'])
        ->name('register');

    Route::post('/register', [RegisteredUserController::class, 'store']);
});

Route::post('/logout', [AuthenticatedSessionController::class, 'destroy'])
    ->middleware('auth')
    ->name('logout');
