<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\MenuController;
use App\Http\Controllers\CustomerController;
use App\Http\Controllers\PesananController;
use App\Http\Controllers\AdminController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

/*
|--------------------------------------------------------------------------
| LOGIN
|--------------------------------------------------------------------------
*/
Route::get('/login', function () {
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
| CUSTOMER (TANPA LOGIN)
|--------------------------------------------------------------------------
*/
Route::get('/customer', [CustomerController::class, 'index'])->name('customer');

Route::post('/pesanan/tambah/{id}', [PesananController::class, 'tambah'])->name('pesanan.tambah');
Route::get('/pesanan', [PesananController::class, 'index'])->name('pesanan.index');
Route::post('/pesanan/hapus/{id}', [PesananController::class, 'hapus'])->name('pesanan.hapus');
Route::post('/pesanan/clear', [PesananController::class, 'clear'])->name('pesanan.clear');

/*
|--------------------------------------------------------------------------
| CHECKOUT
|--------------------------------------------------------------------------
*/
Route::get('/checkout', [PesananController::class, 'checkout'])->name('checkout');
Route::post('/checkout', [PesananController::class, 'prosesCheckout'])->name('checkout.proses');