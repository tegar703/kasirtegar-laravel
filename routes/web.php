<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;
use App\Http\Controllers\KategoriController;
use App\Http\Controllers\BarangController;
use App\Http\Controllers\KasirController;
use App\Http\Controllers\Kasir\OrderController as KasirOrderController;
use App\Http\Controllers\Admin\TransactionController;
use App\Http\Controllers\Admin\DashboardController;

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

Route::get('/', function () {
    return view('auth.login');
});

Auth::routes();

Route::get('/home', [App\Http\Controllers\HomeController::class, 'index'])->name('home');

// Admin Routes
Route::prefix('admin')->name('admin.')->middleware(['auth', 'role:admin'])->group(function () {
    Route::get('/', [DashboardController::class, 'index'])->name('dashboard');
    Route::resource('kategori', KategoriController::class);
    Route::resource('barang', BarangController::class);
    Route::get('transactions', [TransactionController::class, 'index'])->name('transactions.index');
    Route::get('transactions/print', [TransactionController::class, 'print'])->name('transactions.print');
    Route::get('transactions/{order}', [TransactionController::class, 'show'])->name('transactions.show');
    Route::resource('users', \App\Http\Controllers\Admin\UserController::class);
});

// Kasir Routes
Route::prefix('kasir')->name('kasir.')->middleware(['auth', 'role:kasir'])->group(function () {
    Route::get('/transaksi', [KasirController::class, 'transaksi'])->name('transaksi');
    Route::post('/orders', [KasirOrderController::class, 'store'])->name('orders.store');
    Route::get('/orders/pending-count', [KasirOrderController::class, 'pendingCount'])->name('orders.pendingCount');
    Route::get('/orders/pending', [KasirOrderController::class, 'pending'])->name('orders.pending');
    Route::get('/orders/{order}/process', [KasirOrderController::class, 'process'])->name('orders.process');
    Route::post('/orders/{order}/items', [KasirOrderController::class, 'updateItem'])->name('orders.updateItem');
    Route::put('/orders/{order}/update', [KasirOrderController::class, 'updateStatus'])->name('orders.updateStatus');
    Route::get('/orders/{order}/receipt', [KasirOrderController::class, 'receipt'])->name('orders.receipt');
});

// User Routes
Route::prefix('user')->name('user.')->middleware(['auth', 'role:user'])->group(function () {
    Route::get('/dashboard', [\App\Http\Controllers\User\DashboardController::class, 'index'])->name('dashboard');
    Route::get('/menu', [\App\Http\Controllers\User\DashboardController::class, 'menu'])->name('menu');
    Route::post('/orders', [\App\Http\Controllers\User\DashboardController::class, 'store'])->name('orders.store');
    Route::get('/orders/{order}/status', [\App\Http\Controllers\User\DashboardController::class, 'status'])->name('orders.status');
    Route::get('/orders/{order}/check', [\App\Http\Controllers\User\DashboardController::class, 'checkStatus'])->name('orders.check');
});

