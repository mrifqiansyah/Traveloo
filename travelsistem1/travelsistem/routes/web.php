<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\SearchController;
use App\Http\Controllers\PaketController;
use App\Http\Controllers\PemesananController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\AkunController;
use App\Http\Controllers\FeedbackController;

/*
|--------------------------------------------------------------------------
| AUTHENTIKASI (Login, Register, Logout)
|--------------------------------------------------------------------------
*/

// Login
Route::get('/', [AkunController::class, 'formLogin'])->name('login');
Route::post('/', [AkunController::class, 'prosesLogin'])->name('login.process');

// Register
Route::get('/register', [AkunController::class, 'formDaftar'])->name('register');
Route::post('/register', [AkunController::class, 'prosesDaftar'])->name('register.process');

// Logout
Route::get('/logout', function () {
    session()->forget('admin_logged_in');
    return redirect()->route('login');
})->name('logout');


/*
|--------------------------------------------------------------------------
| USER - HALAMAN UTAMA & PENCARIAN
|--------------------------------------------------------------------------
*/

// Halaman utama setelah login
Route::get('/home', [HomeController::class, 'beranda'])->name('home');

// Pencarian
Route::get('/search', [SearchController::class, 'index'])->name('search');

// Daftar paket travel
Route::get('/paket', [PaketController::class, 'index'])->name('paket.index');

// Detail paket travel
Route::get('/about/{id}', [PaketController::class, 'show'])->name('paket.view');

// Form pemesanan
Route::get('/form_pemesanan/{id}', [PemesananController::class, 'showForm'])->name('pemesanan.form');
Route::post('/pemesanan/store', [PemesananController::class, 'store'])->name('pemesanan.store');


/*
|--------------------------------------------------------------------------
| ADMIN - DASHBOARD, MANAJEMEN USER & DESTINASI
|--------------------------------------------------------------------------
*/

// Dashboard admin
Route::get('/admin', [AdminController::class, 'index'])->name('admin.dashboard');

// Manajemen pemesanan
Route::get('/admin/bookings', [AdminController::class, 'bookings'])->name('admin.bookings');

// Manajemen pengguna
Route::get('/admin/users', [AdminController::class, 'users'])->name('admin.users');
Route::get('/admin/users/{id}/edit', [AdminController::class, 'editUser'])->name('admin.users.edit');
Route::post('/admin/users/{id}/update', [AdminController::class, 'updateUser'])->name('admin.users.update');
Route::delete('/admin/users/{id}', [AdminController::class, 'destroyUser'])->name('admin.users.destroy');


/*
|--------------------------------------------------------------------------
| MANAGEMEN DESTINASI
|--------------------------------------------------------------------------
*/

Route::get('/admin/destinations', [AdminController::class, 'destinations'])->name('admin.destinations');

Route::get('/admin/destinations/create', [AdminController::class, 'createDestination'])
    ->name('admin.destinations.create');

Route::post('/admin/destinations/store', [AdminController::class, 'storeDestination'])
    ->name('admin.destinations.store');

Route::get('/admin/destinations/{id}/edit', [AdminController::class, 'editDestination'])->name('admin.destinations.edit');
Route::put('/admin/destinations/{id}/update', [AdminController::class, 'updateDestination'])->name('admin.destinations.update');
Route::delete('/admin/destinations/{id}', [AdminController::class, 'deleteDestination'])->name('admin.destinations.destroy');


/*
|--------------------------------------------------------------------------
| FEEDBACK (USER)
|--------------------------------------------------------------------------
*/

Route::get('/feedback', [FeedbackController::class, 'create'])->name('feedback.form');
Route::post('/feedback', [FeedbackController::class, 'store'])->name('feedback.store');


/*
|--------------------------------------------------------------------------
| FEEDBACK (ADMIN) — DITAMBAHKAN
|--------------------------------------------------------------------------
*/

// Menampilkan daftar feedback di admin dashboard
Route::get('/admin/feedback', [AdminController::class, 'feedback'])->name('admin.feedback');

// Menghapus feedback tertentu dari admin dashboard
Route::delete('/admin/feedback/{id}', [AdminController::class, 'deleteFeedback'])->name('admin.feedback.delete');
