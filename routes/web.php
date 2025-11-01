<?php

use App\Http\Controllers\RestauranController;
use App\Http\Controllers\LoginController;
use App\Http\Controllers\KasirController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "web" middleware group. Make something great!
|
*/
// Rute Login
Route::get('/login', [LoginController::class, 'view'])->name('login')->middleware('guest');
Route::post('/login', [LoginController::class, 'login'])->name('login.perform');
Route::post('/logout', [LoginController::class, 'logout'])->name('logout')->middleware('auth');

Route::get('/register', [LoginController::class, 'showRegisterForm'])->name('register.form');
Route::post('/register', [LoginController::class, 'register'])->name('register');


// Rute Admin
Route::middleware(['auth', 'role:admin'])->group(function () {
    Route::get('/admin', [RestauranController::class, 'admin'])->name('admin.dashboard');
});

//Rute User
Route::middleware(['auth', 'role:user'])->group(function () {
    Route::get('/user', function () {
        return view('User');
    })->name('user.dashboard');
});

// Halaman utama / home
Route::get('/', [RestauranController::class, 'index'])->name('home');

// Halaman order (form dan submit)
Route::get('/order', [RestauranController::class, 'order'])->name('order.form');
Route::post('/order', [RestauranController::class, 'store'])->name('order.store');

// Table data pesanan (opsional)
Route::get('/orders', [RestauranController::class, 'ordersTable'])->name('order.table');
Route::get('/pesanan', [RestauranController::class, 'ordersTable'])->name('order.table');

// Edit dan update
Route::get('/order/edit/{id}', [RestauranController::class, 'edit'])->name('order.edit');
Route::put('/order/update/{id}', [RestauranController::class, 'update'])->name('order.update');

// Hapus
Route::delete('/order/delete/{id}', [RestauranController::class, 'destroy'])->name('order.destroy');

// Tambahan ini penting
Route::get('/about', [RestauranController::class, 'about'])->name('about');;
Route::get('/contact', [RestauranController::class, 'contact'])->name('contact');

// Halaman kasir (tabel readonly + form tambah pesanan) - gunakan RestauranController penjualan
Route::get('/kasir', [RestauranController::class, 'kasir'])->name('kasir');
Route::post('/kasir', [RestauranController::class, 'storeKasir'])->name('kasir.store');
Route::get('/kasir/receipt/{id}', [RestauranController::class, 'kasirReceipt'])->name('kasir.receipt');
