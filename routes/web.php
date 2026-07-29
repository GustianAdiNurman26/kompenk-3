<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\ItemController;
use App\Http\Controllers\BorrowingController;
use App\Http\Controllers\AdminManagementController;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;

Route::get('/', function () {
    return redirect()->route('login'); // Langsung arahkan halaman utama ke halaman login
});

// 1. RUTE PENENGAH SETELAH LOGIN (Dashboard Pintar)
Route::get('/dashboard', function () {
    /** @var \App\Models\User $user */
    $user = Auth::user();

    // Super Admin
    if ($user->hasRole('super-admin')) {
        return redirect()->route('superadmin.index');
    }

    // Admin (Tampilkan tabel peminjaman yang masuk)
    if ($user->hasRole('admin')) {
        $borrowings = \App\Models\Borrowing::with(['user', 'item'])->latest()->get();
        return view('admin.dashboard', compact('borrowings'));
    }

    // User / Mahasiswa (Tampilkan barang yang stoknya > 0)
    $items = \App\Models\Item::where('stok', '>', 0)->latest()->get();
    return view('user.dashboard', compact('items'));
})->middleware(['auth', 'verified'])->name('dashboard');


// 2. RUTE-RUTE YANG MEMBUTUHKAN LOGIN
Route::middleware('auth')->group(function () {

    // A. Rute Khusus User (Mahasiswa)
    Route::middleware(['role:user'])->group(function () {
        Route::post('/pinjam', [BorrowingController::class, 'store'])->name('pinjam.store');
    });

    // B. Rute Khusus Admin & Super Admin (Manajemen Barang & Validasi)
    Route::middleware(['role:admin|super-admin'])->group(function () {
        Route::resource('items', ItemController::class);
        Route::post('/pinjam/{id}/status', [BorrowingController::class, 'updateStatus'])->name('pinjam.status');
    });

    // C. Rute Khusus Super Admin Saja (Manajemen Akun Admin)
    Route::middleware(['role:super-admin'])->group(function () {
        Route::get('/superadmin', [AdminManagementController::class, 'index'])->name('superadmin.index');
        Route::post('/superadmin', [AdminManagementController::class, 'store'])->name('superadmin.store');
        Route::delete('/superadmin/{id}', [AdminManagementController::class, 'destroy'])->name('superadmin.destroy');
    });

    // D. Rute Profil Bawaan Breeze (FR-15 & FR-16)
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__ . '/auth.php';
