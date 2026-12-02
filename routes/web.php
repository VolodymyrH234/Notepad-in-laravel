<?php

use App\Http\Controllers\Auth\RegisteredUserController;
use App\Http\Controllers\Auth\SessionsController;
use App\Http\Controllers\NoteController;
use Illuminate\Support\Facades\Route;

// Публічні сторінки
Route::get('/', function () {
    return view('welcome');
});

Route::view('/about', 'about');

// Адмін-панель (захищена Gate view-admin -> повертає 404 не-адмінам)
Route::view('/admin', 'admin')->can('view-admin');
Route::view('/components-test', 'components-test')->can('view-admin');

// Лише для гостей
Route::middleware('guest')->group(function () {
    Route::get('/register', [RegisteredUserController::class, 'create']);
    Route::post('/register', [RegisteredUserController::class, 'store']);

    Route::get('/login', [SessionsController::class, 'create'])->name('login');
    Route::post('/login', [SessionsController::class, 'store']);
});

// Лише для авторизованих користувачів
Route::middleware('auth')->group(function () {
    Route::delete('/logout', [SessionsController::class, 'destroy']);

    Route::get('/notes', [NoteController::class, 'index']);
    Route::get('/notes/create', [NoteController::class, 'create']);
    Route::post('/notes', [NoteController::class, 'store']);
    Route::get('/notes/{note}', [NoteController::class, 'show']);
    Route::get('/notes/{note}/edit', [NoteController::class, 'edit']);
    Route::patch('/notes/{note}', [NoteController::class, 'update']);
    Route::delete('/notes/{note}', [NoteController::class, 'destroy']);
});