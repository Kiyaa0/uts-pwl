<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\BooksController;
use App\Http\Controllers\SalesController;
use App\Http\Controllers\DashboardController; // Tambahkan ini
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

// --- PERBAIKAN DI SINI ---
// Ubah dari function() langsung ke DashboardController agar data statistik terkirim
Route::get('/dashboard', [DashboardController::class, 'index'])
    ->middleware(['auth', 'verified'])
    ->name('dashboard');

Route::middleware('auth')->group(function () {
    // --- Akses Semua User (Admin & Guest) ---
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    // Halaman Beli Buku (Bisa diakses Admin maupun Guest)
    Route::get('/sales/create', [SalesController::class, 'create'])->name('sales.create');
    Route::post('/sales', [SalesController::class, 'store'])->name('sales.store');

    // --- KHUSUS ADMIN (Halaman Stok & Riwayat) ---
    Route::middleware(['is_staff'])->group(function () {
        // Admin bisa cek riwayat penjualan
        Route::get('/sales', [SalesController::class, 'index'])->name('sales.index');
        Route::get('/sales/{sale}', [SalesController::class, 'show'])->name('sales.show');

        // Admin mengelola stok buku dan produk
        Route::resource('books', BooksController::class);
        Route::resource('products', ProductController::class);
        Route::patch('/book/{book}/add-stock', [BooksController::class, 'restock'])->name('books.restock');
    });
});

require __DIR__ . '/auth.php';