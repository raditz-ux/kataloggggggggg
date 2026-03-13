<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\CommentController;
use App\Http\Controllers\ChatController;
use App\Http\Controllers\ProductChatController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
*/

// --- 1. Rute Publik ---
Route::get('/', [ProductController::class, 'index']);

// --- 2. Rute Guest (Hanya untuk yang Belum Login) ---
Route::get('/login', [AuthController::class, 'login'])->name('login');
Route::post('/login', [AuthController::class, 'loginProses']);
Route::get('/register', [AuthController::class, 'register']);
Route::post('/register', [AuthController::class, 'registerProses']);

// --- 3. Rute Authenticated (Harus Login) ---
Route::get('/logout', [AuthController::class, 'logout']);
Route::post('/komentar', [CommentController::class, 'store']);

// Fitur Chat
Route::get('/chat', [ChatController::class, 'index']); // Daftar Chat Utama
Route::get('/chat/{id}', [ProductChatController::class, 'chat']); // Chat Berdasarkan Produk
Route::post('/chat/send', [ProductChatController::class, 'send']); // Mengirim Pesan

// --- 4. Rute Khusus Admin ---
Route::get('/admin', [ProductController::class, 'admin']);
Route::post('/produk/tambah', [ProductController::class, 'store']);
Route::get('/produk/hapus/{id}', [ProductController::class, 'destroy']);

// Fitur Edit Produk
Route::get('/produk/edit/{id}', [ProductController::class, 'edit']);
Route::post('/produk/update/{id}', [ProductController::class, 'update']);   