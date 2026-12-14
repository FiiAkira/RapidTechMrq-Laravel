<?php

use App\Http\Controllers\Admin\AuthController;
use App\Http\Controllers\Admin\CalendarController;
use App\Http\Controllers\Admin\CustomerController;
use App\Http\Controllers\Admin\InvoiceController;
use App\Http\Controllers\Admin\PostController;
use App\Http\Controllers\GalleryController;
use App\Support\Usaha;
use Illuminate\Support\Facades\Route;

// Halaman publik. Didaftarkan dua kali: Bahasa Indonesia di "/" dan English di "/en".
// Nama rute English berawalan "en." (misalnya en.galeri.index). Bahasanya diatur middleware SetLocale.
$publik = function () {
    Route::get('/', function () {
        return view('welcome');
    })->name('home');

    // Galeri publik "Bukti Nyata Servis"
    Route::get('/galeri', [GalleryController::class, 'index'])->name('galeri.index');
    Route::get('/galeri/{post}', [GalleryController::class, 'show'])->name('galeri.show');
};
Route::group([], $publik);
Route::prefix('en')->name('en.')->group($publik);

// Statistik realtime untuk angka "Laptop Ditangani" di beranda
Route::get('/statistik.json', fn () => response()->json([
    'laptop_ditangani' => Usaha::laptopDitangani(),
]))->name('statistik');

// Mode admin
Route::prefix('admin')->name('admin.')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->middleware('throttle:5,1')->name('login.submit');

    Route::middleware('auth')->group(function () {
        Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
        Route::redirect('/', '/admin/invoice');

        Route::get('/postingan', [PostController::class, 'index'])->name('posts.index');
        Route::get('/postingan/baru', [PostController::class, 'create'])->name('posts.create');
        Route::post('/postingan', [PostController::class, 'store'])->name('posts.store');
        Route::get('/postingan/{post}/edit', [PostController::class, 'edit'])->name('posts.edit');
        Route::put('/postingan/{post}', [PostController::class, 'update'])->name('posts.update');
        Route::patch('/postingan/{post}/tampil', [PostController::class, 'toggle'])->name('posts.toggle');
        Route::delete('/postingan/{post}', [PostController::class, 'destroy'])->name('posts.destroy');

        // Invoice servis
        Route::get('/invoice', [InvoiceController::class, 'index'])->name('invoices.index');
        Route::get('/invoice/baru', [InvoiceController::class, 'create'])->name('invoices.create');
        Route::post('/invoice', [InvoiceController::class, 'store'])->name('invoices.store');
        Route::get('/invoice/kalender', [CalendarController::class, 'invoice'])->name('invoices.kalender');
        Route::get('/invoice/{invoice}', [InvoiceController::class, 'show'])->name('invoices.show');
        Route::get('/invoice/{invoice}/edit', [InvoiceController::class, 'edit'])->name('invoices.edit');
        Route::put('/invoice/{invoice}', [InvoiceController::class, 'update'])->name('invoices.update');
        Route::delete('/invoice/{invoice}', [InvoiceController::class, 'destroy'])->name('invoices.destroy');
        Route::get('/invoice/{invoice}/bukti', [InvoiceController::class, 'bukti'])->name('invoices.bukti');

        // Data pelanggan
        Route::get('/pelanggan', [CustomerController::class, 'index'])->name('customers.index');
        Route::get('/pelanggan/cari', [CustomerController::class, 'cari'])->name('customers.cari');
        Route::get('/pelanggan/export', [CustomerController::class, 'export'])->name('customers.export');
        Route::get('/pelanggan/kalender', [CalendarController::class, 'pelanggan'])->name('customers.kalender');
        Route::get('/pelanggan/{customer}', [CustomerController::class, 'show'])->name('customers.show');
        Route::put('/pelanggan/{customer}', [CustomerController::class, 'update'])->name('customers.update');
        Route::delete('/pelanggan/{customer}', [CustomerController::class, 'destroy'])->name('customers.destroy');
    });
});
