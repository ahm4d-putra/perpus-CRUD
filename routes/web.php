<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProfileController;

// Hanya import controller dari folder Admin
use App\Http\Controllers\Admin\CategoryController;
use App\Http\Controllers\Admin\BookController;
use App\Http\Controllers\BorrowingController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
*/

Route::get('/', function () {
    return view('welcome');
});

Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

// Route grup untuk admin
Route::middleware(['auth', 'admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::resource('categories', CategoryController::class);
    Route::resource('books', BookController::class);
});
Route::middleware(['auth'])->group(function () {
    // Halaman katalog buku untuk user
    Route::get('/katalog', [BorrowingController::class, 'catalog'])->name('catalog');
    // Proses ajukan peminjaman
    Route::post('/pinjam/{book}', [BorrowingController::class, 'borrow'])->name('borrow.store');
    // Halaman riwayat peminjaman user
    Route::get('/riwayat', [BorrowingController::class, 'history'])->name('borrow.history');
});

// Route khusus admin untuk menyetujui peminjaman
Route::middleware(['auth', 'admin'])->prefix('admin')->name('admin.')->group(function () {
    // ... route admin lainnya
    Route::get('/peminjaman', [BorrowingController::class, 'pendingRequests'])->name('borrow.pending');
    Route::post('/peminjaman/approve/{borrowing}', [BorrowingController::class, 'approve'])->name('borrow.approve');
    Route::post('/peminjaman/reject/{borrowing}', [BorrowingController::class, 'reject'])->name('borrow.reject');
});

require __DIR__.'/auth.php';