<?php

use App\Http\Controllers\Api\AdminController;
use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\InformasiController;
use App\Http\Controllers\Api\KategoriController;
use App\Http\Controllers\Api\KomentarController;
use App\Http\Controllers\Api\TodoController;
use App\Http\Controllers\Api\UserController;
use Illuminate\Support\Facades\Route;

// Route Public (tanpa login)
Route::post('/register', [AuthController::class, 'register']);
Route::post('/login', [AuthController::class, 'login']);
Route::post('/admin/login', [AuthController::class, 'adminLogin']);

Route::get('/kategori', [KategoriController::class, 'index']);
Route::get('/todo', [TodoController::class, 'index']);
Route::get('/informasi', [InformasiController::class, 'index']);
Route::get('/informasi/{id}', [InformasiController::class, 'show']);
Route::get('/komentar', [KomentarController::class, 'index']);
Route::get('/komentar/{id}', [KomentarController::class, 'show']);
Route::get('/admins', [AdminController::class, 'index']);

// Route Protected (harus login)
Route::middleware('auth:sanctum')->group(function () {

    Route::post('/logout', [AuthController::class, 'logout']);

    // kategori
    Route::get('/kategori/{id}', [KategoriController::class, 'show']); // read kategori by id
    Route::post('/kategori', [KategoriController::class, 'store']); // create kategori
    Route::put('/kategori/{id}', [KategoriController::class, 'update']); // update kategori
    Route::delete('/kategori/{id}', [KategoriController::class, 'destroy']); // delete kategori

    // todo
    Route::get('/todo/{id}', [TodoController::class, 'show']); // read todo by id
    Route::post('/todo', [TodoController::class, 'store']); // create todo
    Route::put('/todo/{id}', [TodoController::class, 'update']); // update todo
    Route::delete('/todo/{id}', [TodoController::class, 'destroy']); // delete todo

    // informasi sekolah
    Route::post('/informasi', [InformasiController::class, 'store']);
    Route::put('/informasi/{id}', [InformasiController::class, 'update']);
    Route::delete('/informasi/{id}', [InformasiController::class, 'destroy']);

    // komentar informasi
    Route::post('/komentar', [KomentarController::class, 'store']);

    // admin
    Route::post('/admins', [AdminController::class, 'store']);
    // user
    Route::get('/users', [UserController::class, 'index']);
    Route::get('/users/{id}', [UserController::class, 'show']);
    Route::put('/users/{id}', [UserController::class, 'update']);
    Route::delete('/users/{id}', [UserController::class, 'destroy']);


});
// Menghasilkan:
// GET    /users                 → index
// POST   /users                 → store
// GET    /users/create          → create
// GET    /users/{id}            → show
// GET    /users/{id}/edit       → edit
// PUT    /users/{id}            → update
// DELETE /users/{id}            → destroy
