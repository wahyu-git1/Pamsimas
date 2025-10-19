<?php

// use Illuminate\Support\Facades\Route;

// Route::view('/', 'welcome');

// Route::view('dashboard', 'dashboard')
//     ->middleware(['auth', 'verified'])
//     ->name('dashboard');



// require __DIR__.'/auth.php';
// <?php
// use app\Http\Livewire\Dashboard;

use App\Livewire\Dashboard;
use Illuminate\Support\Facades\Route;
// use App\Livewire\Users\Index as UsersIndex;
// use App\Livewire\Tarif\Index as TarifIndex;

use App\Livewire\Customers\Index as CustomersIndex;
use App\Livewire\Laporan\LaporanManagement;
use App\Livewire\Pemakaian\Index as PemakaianIndex;
use App\Livewire\Tagihan\Index as TagihanIndex;
use App\Livewire\Pembayaran\PembayaranManagement as PembayaranManagement;
use App\Livewire\Profile\Edit as ProfileEdit;
use App\Livewire\Tarif\TarifManagement;
use App\Livewire\Users\UserManagement;
use App\Models\Tagihan;
use Illuminate\Support\Facades\Auth;

Route::get('/', function () {
    return redirect('/dashboard');
});

    // Profile Routes - accessible by all authenticated users
    

// ==================================================
Route::middleware(['auth'])->group(function () {
    Route::get('/dashboard', Dashboard::class)->name('dashboard');


    Route::get('/profile', ProfileEdit::class)->name('profile.edit');
  

      // Admin Routes
    Route::middleware(['admin'])->group(function () {
        Route::get('/users', UserManagement::class)->name('users.UserManagement');
        Route::get('/tarif', TarifManagement::class)->name('tarif.TarifManagement');
        // Route::get('/tagihan', TagihanIndex::class)->name('tagihan.index');
        Route::get('/laporan', LaporanManagement::class)->name('laporan.index');

        // Route::get('/usersCrud', UserManagement::class)->name('users.index');

    });

    // Pegawai & Admin Routes
    Route::middleware(['pegawai'])->group(function () {
        Route::get('/customers', CustomersIndex::class)->name('customers.index');
        Route::get('/pemakaian', PemakaianIndex::class)->name('pemakaian.index');
        Route::get('/tagihan', TagihanIndex::class)->name('tagihan.index');
        Route::get('/pembayaran', PembayaranManagement::class)->name('pembayaran.index');


    });

    // Customer Routes
    Route::middleware(['customer'])->group(function () {
        Route::get('/tagihan-saya', TagihanIndex::class)->name('tagihan.saya');
        Route::get('/riwayat-pembayaran', PembayaranManagement::class)->name('pembayaran.riwayat');
    });
    Route::post('/logout', function () {
        Auth::guard('web')->logout();
        request()->session()->invalidate();
        request()->session()->regenerateToken();
        return redirect('/');
    })->name('logout');



});

// // Tambahkan ini di luar middleware auth
// Route::get('/logout', function () {
//     Auth::guard('web')->logout();
//     request()->session()->invalidate();
//     request()->session()->regenerateToken();
//     return redirect('/login');
// })->name('logout');



require __DIR__.'/auth.php';