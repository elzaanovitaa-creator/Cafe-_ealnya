<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\MenuController;
use App\Http\Controllers\CustomerController;
use App\Http\Controllers\PesananController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\CheckoutController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

/*
|--------------------------------------------------------------------------
| LOGIN
|--------------------------------------------------------------------------
*/
Route::get('/', function () {
    return view('auth.login');
})->name('login');

Route::post('/login', function (Request $request) {
    $credentials = $request->validate([
        'email' => 'required|email',
        'password' => 'required',
    ]);

    if (Auth::attempt($credentials)) {
        $request->session()->regenerate();
        return redirect('/menu');
    }

    return back()->withErrors([
        'email' => 'Login gagal',
    ]);
})->name('login.post');

Route::post('/logout', function (Request $request) {
    Auth::logout();
    $request->session()->invalidate();
    $request->session()->regenerateToken();
    return redirect('/login');
})->name('logout');

/*
|--------------------------------------------------------------------------
| ADMIN (HARUS LOGIN)
|--------------------------------------------------------------------------
*/
Route::middleware('auth')->group(function () {
    Route::get('/menu', [MenuController::class, 'index'])->name('admin.menu');
    Route::post('/menu', [MenuController::class, 'store'])->name('admin.menu.store');

    Route::get('/admin/pesanan', [AdminController::class, 'pesanan'])->name('admin.pesanan');
});

/*
|--------------------------------------------------------------------------
| CUSTOMER
|--------------------------------------------------------------------------
*/
Route::get('/customer', [CustomerController::class, 'index'])->name('customer');

Route::post('/pesanan/tambah/{id}', [PesananController::class, 'tambah'])->name('pesanan.tambah');
Route::get('/pesanan', [PesananController::class, 'index'])->name('pesanan.index');
Route::post('/pesanan/hapus/{id}', [PesananController::class, 'hapus'])->name('pesanan.hapus');
Route::post('/pesanan/clear', [PesananController::class, 'clear'])->name('pesanan.clear');

/*
|--------------------------------------------------------------------------
| CHECKOUT (ECOMMERCE STYLE)
|--------------------------------------------------------------------------
*/
Route::get('/checkout', [CheckoutController::class, 'index'])->name('checkout.index');
Route::get('/checkout/metode', [CheckoutController::class, 'metode'])->name('checkout.metode');
Route::post('/checkout/metode', [CheckoutController::class, 'simpanMetode'])->name('checkout.metode.simpan');
Route::get('/checkout/pembayaran', [CheckoutController::class, 'pembayaran'])->name('checkout.pembayaran');
Route::post('/checkout/proses', [CheckoutController::class, 'proses'])->name('checkout.proses');
