<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\LoginController;
use App\Http\Controllers\DbController; 

Route::get('/', fn() => redirect('/edit'));

// ログイン関連
Route::get('/login', fn() => view('login'))->name('login');
Route::post('/syoseki/usercheck', [LoginController::class, 'usercheck']);
Route::get('/home', [LoginController::class, 'home']);
Route::get('/logout', [LoginController::class, 'logout']);

// 登録関連 
Route::get('/register', [DbController::class, 'showRegister']);
Route::post('/register', [DbController::class, 'register']);

// 経理メニュー
Route::get('/keiri', [DbController::class, 'keiriMenu']);

// editメニュー
Route::get('/edit/{id}', [DbController::class, 'showEdit']);

// reviewメニュー
Route::get('/review', [DbController::class, 'showReview']);

Route::get('/syoseki/review/create/{id}', [DbController::class, 'showCreateReview']);
Route::get('/syoseki/review/{id}', [DbController::class, 'showSyosekiReview'])->name('syoseki.review');

Route::post('/syoseki/reviewRegistration', [DbController::class, 'reviewRegistration']);

Route::post('/syoseki/reviewUpdate', [DbController::class, 'reviewUpdate']);
Route::post('/syoseki/reviewDelete', [DbController::class, 'reviewDelete']);