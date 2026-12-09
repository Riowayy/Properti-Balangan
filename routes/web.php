<?php

use App\Http\Controllers\PublicCatalogController;
use App\Livewire\Admin\Dashboard;
use Illuminate\Support\Facades\Route;
use Laravel\Fortify\Http\Controllers\AuthenticatedSessionController;

Route::get('/', fn () => response()->view('home')->header('Cache-Control', 'private, no-store'))->name('home');
Route::view('/tentang-kami', 'about')->name('about');
Route::view('/panduan', 'guide')->name('guide');
Route::get('/wilayah', fn () => response()->view('region')->header('Cache-Control', 'private, no-store'))->name('region');
Route::get('/katalog', [PublicCatalogController::class, 'index'])->name('catalog.index');
Route::get('/katalog/{property}', [PublicCatalogController::class, 'show'])->whereNumber('property')->name('catalog.show');
Route::get('/katalog/{property}/foto/{image}', [PublicCatalogController::class, 'photo'])
    ->whereNumber(['property', 'image'])->name('catalog.photo');
Route::get('/katalog/{property}/kontak', [PublicCatalogController::class, 'contact'])
    ->whereNumber('property')->name('catalog.contact');

Route::livewire('/admin/dashboard', Dashboard::class)
    ->middleware(['auth:web', 'can:access-admin', 'cache.headers:private;no_store'])
    ->name('admin.dashboard');

Route::middleware('guest:web')->group(function () {
    Route::get('/login', [AuthenticatedSessionController::class, 'create'])->name('login');
    Route::post('/login', [AuthenticatedSessionController::class, 'store'])
        ->middleware('throttle:login')
        ->name('login.store');
});

Route::post('/logout', [AuthenticatedSessionController::class, 'destroy'])
    ->middleware('auth:web')
    ->name('logout');
