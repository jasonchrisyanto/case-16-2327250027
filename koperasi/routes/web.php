<?php

use App\Http\Controllers\Admin;
use App\Http\Controllers\AnnouncementController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\Member;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Halaman publik
|--------------------------------------------------------------------------
*/
Route::view('/', 'home')->name('home');

/*
|--------------------------------------------------------------------------
| Autentikasi (hanya untuk tamu / belum login)
| throttle:5,1 = maksimal 5 percobaan per menit (mencegah brute force)
|--------------------------------------------------------------------------
*/
Route::middleware('guest')->group(function () {
    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [AuthController::class, 'register'])->middleware('throttle:5,1');

    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->middleware('throttle:5,1');

    Route::get('/status-pendaftaran', [AuthController::class, 'showStatusForm'])->name('register.status');
    Route::post('/status-pendaftaran', [AuthController::class, 'checkStatus'])->middleware('throttle:5,1');
});

/*
|--------------------------------------------------------------------------
| Area yang membutuhkan login
|--------------------------------------------------------------------------
*/
Route::middleware('auth')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    // Pengumuman: bisa dilihat semua pengguna yang login
    Route::get('/pengumuman', [AnnouncementController::class, 'index'])->name('announcements.index');
    Route::get('/pengumuman/{announcement}', [AnnouncementController::class, 'show'])->name('announcements.show');

    /*
    | Anggota — wajib role anggota DAN akun sudah disetujui admin
    */
    Route::middleware(['role:anggota', 'approved'])
        ->prefix('anggota')->name('member.')
        ->group(function () {
            Route::get('/pinjaman', [Member\LoanController::class, 'index'])->name('loans.index');
            Route::get('/pinjaman/ajukan', [Member\LoanController::class, 'create'])->name('loans.create');
            Route::post('/pinjaman', [Member\LoanController::class, 'store'])->name('loans.store');
            Route::get('/pinjaman/{loan}', [Member\LoanController::class, 'show'])->name('loans.show');

            Route::get('/pembayaran', [Member\PaymentController::class, 'index'])->name('payments.index');
            Route::get('/pinjaman/{loan}/bayar', [Member\PaymentController::class, 'create'])->name('payments.create');
            Route::post('/pinjaman/{loan}/bayar', [Member\PaymentController::class, 'store'])->name('payments.store');
        });

    /*
    | Admin
    */
    Route::middleware('role:admin')
        ->prefix('admin')->name('admin.')
        ->group(function () {
            Route::get('/anggota', [Admin\MemberController::class, 'index'])->name('members.index');
            Route::get('/anggota/{member}', [Admin\MemberController::class, 'show'])->name('members.show');
            Route::patch('/anggota/{member}/verifikasi', [Admin\MemberController::class, 'verify'])->name('members.verify');

            Route::get('/pinjaman', [Admin\LoanController::class, 'index'])->name('loans.index');
            Route::get('/pinjaman/{loan}', [Admin\LoanController::class, 'show'])->name('loans.show');
            Route::patch('/pinjaman/{loan}/verifikasi', [Admin\LoanController::class, 'verify'])->name('loans.verify');

            Route::get('/pembayaran', [Admin\PaymentController::class, 'index'])->name('payments.index');
            Route::patch('/pembayaran/{payment}/verifikasi', [Admin\PaymentController::class, 'verify'])->name('payments.verify');

            // CRUD pengumuman (tanpa show, karena admin melihat lewat halaman publik)
            Route::resource('pengumuman', Admin\AnnouncementController::class)
                ->except('show')
                ->parameters(['pengumuman' => 'announcement'])
                ->names('announcements');
        });
});
