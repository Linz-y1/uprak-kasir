<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;
use App\Livewire\Beranda;
use App\Livewire\User;
use App\Livewire\Transaksi;
use App\Livewire\Produk;
use App\Livewire\Laporan;
use App\Http\Controllers\HomeController;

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
    return redirect()->route('login');
});

Auth::routes();

Route::middleware(['auth'])->group(function () {
    Route::get('/beranda', Beranda::class)->name('beranda');
    Route::get('/user', User::class)->name('user');
    Route::get('/transaksi', Transaksi::class)->name('transaksi');
    Route::get('/produk', Produk::class)->name('produk');
    Route::get('/laporan', Laporan::class)->name('laporan');
    Route::get('/cetak', [HomeController::class, 'cetak'])->name('cetak');
});
