<?php
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\Admin\ProductController;

// === WEBSITE SIX CAR WASH (PUBLIK) ===
Route::get('/', function () { return view('pages.home'); });
Route::get('/services', function () { return view('pages.services'); });
Route::get('/about', function () { return view('pages.about'); });
Route::get('/booking', function () { return view('pages.booking'); });
Route::get('/gallery', function () { return view('pages.gallery'); });
Route::get('/admin', function () { return view('pages.admin'); });

// === AUTH MANUAL ===
Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login']);
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// === ADMIN - DIPROTEKSI ===
Route::middleware(['auth'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/dashboard', function () {
        return view('admin.dashboard');
    })->name('dashboard');

    Route::resource('products', ProductController::class);
});