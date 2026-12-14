<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\BookController;
use App\Http\Controllers\AuthorController;
use App\Http\Controllers\MemberController;
use App\Http\Controllers\PublisherController;
use App\Http\Controllers\LoanController;

// 1. Halaman Paling Awal (Halaman Depan / Welcome Screen)
Route::get('/', function () {
    return view('welcome');
});

// 2. Halaman Login
Route::get('/login', function () {
    return view('login');
});

// 3. Halaman Dashboard Utama
Route::get('/dashboard', [DashboardController::class, 'index']);

// 4. Modul Buku (Books) - Lengkap Index, Store, & Delete
Route::get('/buku', [BookController::class, 'index']);
Route::post('/buku', [BookController::class, 'store']);
Route::delete('/buku/{id}', [BookController::class, 'destroy']);

// 5. Modul Penulis (Authors) - Lengkap Index, Store, & Delete
Route::get('/authors', [AuthorController::class, 'index']);
Route::post('/authors', [AuthorController::class, 'store']);
Route::delete('/authors/{id}', [AuthorController::class, 'destroy']);

// 6. Modul Anggota (Members) - Lengkap Index, Store, & Delete
Route::get('/members', [MemberController::class, 'index']);
Route::post('/members', [MemberController::class, 'store']);
Route::delete('/members/{id}', [MemberController::class, 'destroy']);

// 7. Modul Penerbit (Publishers) - Lengkap Index, Store, & Delete
Route::get('/publishers', [PublisherController::class, 'index']);
Route::post('/publishers', [PublisherController::class, 'store']);
Route::delete('/publishers/{id}', [PublisherController::class, 'destroy']);

// 8. Modul Peminjaman (Loans)
Route::get('/loans', [LoanController::class, 'index']);
Route::post('/loans', [LoanController::class, 'store']);