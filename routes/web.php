<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\BookController;
use App\Http\Controllers\BorrowingController;
use App\Http\Controllers\ChatbotController;
use App\Http\Controllers\PenaltyController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\Admin\BookManagementController;
use App\Http\Controllers\Admin\MemberController;
use App\Http\Middleware\EnsureAdmin;


// Guest routes
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->name('login.post');






    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [AuthController::class, 'register']);
});

// Authenticated routes (user)
Route::middleware('auth')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');


    // Dashboard
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    // Books
    Route::get('/catalog', [BookController::class, 'index'])->name('catalog');
    Route::get('/books', [BookController::class, 'list'])->name('books.list');

    // Borrowing
    Route::get('/borrowing-history', [BorrowingController::class, 'history'])->name('borrowing.history');
    Route::post('/borrow/{book}', [BorrowingController::class, 'borrow'])->name('borrow');
    Route::post('/return/{borrowing}', [BorrowingController::class, 'return'])->name('return');

    // Penalties
    Route::get('/penalties', [PenaltyController::class, 'index'])->name('penalties');
    Route::post('/penalty/pay/{penalty}', [PenaltyController::class, 'pay'])->name('penalty.pay');

    // Chatbot
    Route::post('/chatbot/message', [ChatbotController::class, 'message'])->name('chatbot.message');
});

// Authenticated routes (admin)
Route::middleware(['auth', EnsureAdmin::class])->group(function () {

    Route::prefix('admin')->name('admin.')->group(function () {

        Route::get('/books', [BookManagementController::class, 'index'])->name('books.index');
        Route::get('/books/create', [BookManagementController::class, 'create'])->name('books.create');
        Route::post('/books', [BookManagementController::class, 'store'])->name('books.store');
        Route::get('/books/{book}/edit', [BookManagementController::class, 'edit'])->name('books.edit');
        Route::put('/books/{book}', [BookManagementController::class, 'update'])->name('books.update');
        Route::delete('/books/{book}', [BookManagementController::class, 'destroy'])->name('books.destroy');

        Route::get('/members', [MemberController::class, 'index'])->name('members.index');
        Route::put('/members/{user}', [MemberController::class, 'update'])->name('members.update');
        Route::delete('/members/{user}', [MemberController::class, 'destroy'])->name('members.destroy');
    });
});

Route::get('/', function () {
    if (auth()->check()) {
        return redirect()->route('dashboard');
    }

    return redirect()->route('login');
});

