<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\MemberController;
use App\Http\Controllers\AuthorController;
use App\Http\Controllers\PublisherController;
use App\Http\Controllers\BookController;
use App\Http\Controllers\LoanController;
use App\Http\Controllers\AuthController;

// Route publik (bisa diakses tanpa token untuk praktikum Minggu 10)
Route::post('/login', [AuthController::class, 'login']);
Route::apiResource('members', MemberController::class);
Route::apiResource('authors', AuthorController::class);
Route::apiResource('books', BookController::class);

// Route yang masih dilindungi oleh middleware auth:sanctum
Route::middleware('auth:sanctum')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout']);
    Route::apiResource('publishers', PublisherController::class);
    Route::apiResource('loans', LoanController::class);
});