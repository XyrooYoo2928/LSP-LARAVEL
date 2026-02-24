<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\LoginController;
use App\Http\Controllers\RegisterController;
use App\Http\Controllers\BukuController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\TransaksiController;
use App\Http\Controllers\AdminTransaksiController;

/*
|--------------------------------------------------------------------------
| AUTH
|--------------------------------------------------------------------------
*/

// REGISTER
Route::get('/register', [RegisterController::class, 'index'])->name('register');
Route::post('/register', [RegisterController::class, 'store']);

// LOGIN
Route::get('/login', [LoginController::class, 'index'])->name('login');
Route::post('/login', [LoginController::class, 'authenticate']);
Route::post('/logout', [LoginController::class, 'logout'])->name('logout');

// DEFAULT
Route::get('/', fn () => redirect('/login'));

/*
|--------------------------------------------------------------------------
| ADMIN (LOGIN REQUIRED)
|--------------------------------------------------------------------------
*/
Route::middleware(['auth'])->group(function () {

    // ================= DASHBOARD ADMIN =================
    Route::get('/admin/dashboard', function () {
        return view('admin.dashboard');
    })->name('admin.dashboard');

    // ================= MASTER DATA =================
    Route::resource('buku', BukuController::class);

    /*
    |--------------------------------------------------------------------------
    | ADMIN - ANGGOTA (USER)
    |--------------------------------------------------------------------------
    */
    Route::prefix('admin/anggota')->group(function () {

        Route::get('/', [UserController::class, 'index'])
            ->name('anggota.index');

        Route::get('/create', function () {
            return view('anggota.create');
        })->name('anggota.create');

        Route::post('/', [UserController::class, 'store'])
            ->name('anggota.store');

        Route::get('/{id}/edit', function ($id) {
            $user = \App\Models\User::findOrFail($id);
            return view('anggota.edit', compact('user'));
        })->name('anggota.edit');

        // ✅ Tambahkan route update ini
        Route::put('/{id}', [UserController::class, 'update'])
            ->name('anggota.update');

        Route::delete('/{id}', [UserController::class, 'destroy'])
            ->name('anggota.destroy');
    });
    // ================= TRANSAKSI ADMIN =================
    Route::resource('admin/transaksi', AdminTransaksiController::class)
        ->names('admin.transaksi');
});

/*
|--------------------------------------------------------------------------
| SISWA (LOGIN REQUIRED)
|--------------------------------------------------------------------------
*/
Route::middleware(['auth'])->group(function () {

    // ================= DASHBOARD SISWA =================
   Route::get('/siswa/dashboard', function () {

    $transaksi = \App\Models\Transaksi::with('buku')
        ->where('user_id', auth()->id())
        ->where('status', 'dipinjam')
        ->get();

    return view('siswa.dashboard', compact('transaksi'));

})->name('siswa.dashboard');

Route::get('/transaksi/pengembalian', [TransaksiController::class, 'pengembalian'])
    ->name('transaksi.pengembalian');

    // ================= TRANSAKSI SISWA =================
   Route::resource('transaksi', TransaksiController::class)
    ->except(['edit', 'show']);
});