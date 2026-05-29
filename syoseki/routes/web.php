<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\ReviewController;
use App\Http\Controllers\BookController;
use App\Http\Controllers\TopController;
use App\Http\Controllers\DbController;

Route::get('/', function () {
    return view('index');
});

Route::get('/login', [AuthController::class, 'showLoginForm'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->name('login.submit');

Route::get('/books', [BookController::class, 'index'])->name('books.index');

Route::post('/review/store', [ReviewController::class, 'store'])->name('review.store');

Route::post('/syoseki/usercheck', [DbController::class, 'usercheck']);

Route::get('/syoseki/top', [DbController::class, 'index']);

Route::get('/syoseki/set-id/{id}', [DbController::class, 'setsyoseki_id']);

Route::get('/syoseki/review/{id}', [DbController::class, 'review'])->name('syoseki.review');

Route::post('/syoseki/reviewRegistration', [DbController::class, 'reviewRegistration']);

Route::get('/show', [BookController::class, 'showBook']);
Route::get('/syoseki/review/create/{id}', [DbController::class, 'reviewCreate'])->name('syoseki.review.create');
Route::post('/syoseki/reviewUpdate', [DbController::class, 'reviewUpdate']);
Route::post('/syoseki/reviewDelete', [DbController::class, 'reviewDelete']);

Route::post('/syoseki/reviewConfirm', [DbController::class, 'reviewConfirm']);