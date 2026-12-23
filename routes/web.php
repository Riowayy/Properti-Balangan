<?php

use App\Http\Controllers\OwnerPasswordController;
use App\Http\Controllers\PropertyPhotoController;
use App\Http\Controllers\PublicCatalogController;
use App\Livewire\Admin\Dashboard;
use App\Livewire\Admin\MasterData;
use App\Livewire\Admin\OwnerDetail;
use App\Livewire\Admin\OwnerIndex;
use App\Livewire\Admin\PropertyEditor;
use App\Livewire\Admin\PropertyIndex;
use App\Livewire\Admin\ReviewDetail;
use App\Livewire\Admin\ReviewIndex;
use App\Livewire\Owner\Dashboard as OwnerDashboard;
use App\Livewire\Owner\PropertyEditor as OwnerPropertyEditor;
use App\Livewire\Owner\PropertyIndex as OwnerPropertyIndex;
use Illuminate\Support\Facades\Route;
use Laravel\Fortify\Http\Controllers\AuthenticatedSessionController;

Route::get('/', fn () => response()->view('home')->header('Cache-Control', 'private, no-store'))->name('home');
Route::view('/tentang-kami', 'about')->name('about');
Route::view('/panduan', 'guide')->name('guide');
Route::get('/wilayah', fn () => response()->view('region')->header('Cache-Control', 'private, no-store'))->name('region');
Route::get('/katalog', [PublicCatalogController::class, 'index'])->name('catalog.index');
Route::get('/katalog/{property}', [PublicCatalogController::class, 'show'])->whereNumber('property')->name('catalog.show');
Route::get('/katalog/{property}/foto/{image}', [PropertyPhotoController::class, 'catalog'])
    ->whereNumber(['property', 'image'])->name('catalog.photo');
Route::get('/katalog/{property}/kontak', [PublicCatalogController::class, 'contact'])
    ->whereNumber('property')->name('catalog.contact');

Route::middleware(['auth:web', 'can:access-admin', 'cache.headers:private;no_store'])
    ->prefix('admin')->name('admin.')->group(function () {
        Route::livewire('/dashboard', Dashboard::class)->name('dashboard');
        Route::livewire('/master-data', MasterData::class)->name('master-data.index');
        Route::livewire('/pemilik', OwnerIndex::class)->name('owners.index');
        Route::livewire('/pemilik/{owner}', OwnerDetail::class)->whereNumber('owner')->name('owners.show');
        Route::livewire('/properti', PropertyIndex::class)->name('properties.index');
        Route::livewire('/properti/tambah', PropertyEditor::class)->name('properties.create');
        Route::livewire('/properti/{property}/edit', PropertyEditor::class)->whereNumber('property')->name('properties.edit');
        Route::livewire('/pemeriksaan', ReviewIndex::class)->name('reviews.index');
        Route::livewire('/pemeriksaan/riwayat', ReviewIndex::class)->name('reviews.history');
        Route::livewire('/pemeriksaan/riwayat/{review}', ReviewDetail::class)->whereNumber('review')->name('reviews.record');
        Route::livewire('/pemeriksaan/{property}', ReviewDetail::class)->whereNumber('property')->name('reviews.show');
        Route::get('/properti/{property}/foto/{image}', [PropertyPhotoController::class, 'workspace'])
            ->whereNumber(['property', 'image'])->name('properties.photo');
    });

Route::middleware(['auth:web', 'can:access-owner', 'cache.headers:private;no_store'])
    ->prefix('pemilik')->name('owner.')->group(function () {
        Route::livewire('/dashboard', OwnerDashboard::class)->name('dashboard');
        Route::livewire('/properti', OwnerPropertyIndex::class)->name('properties.index');
        Route::livewire('/properti/tambah', OwnerPropertyEditor::class)->name('properties.create');
        Route::livewire('/properti/{property}/ubah', OwnerPropertyEditor::class)->whereNumber('property')->name('properties.edit');
        Route::get('/properti/{property}/foto/{image}', [PropertyPhotoController::class, 'workspace'])
            ->whereNumber(['property', 'image'])->name('properties.photo');
    });

Route::middleware('guest:web')->group(function () {
    Route::get('/akun/atur-kata-sandi/{token}', [OwnerPasswordController::class, 'edit'])->name('owner.password.edit');
    Route::post('/akun/atur-kata-sandi', [OwnerPasswordController::class, 'update'])
        ->middleware('throttle:6,1')->name('owner.password.update');
    Route::get('/login', [AuthenticatedSessionController::class, 'create'])->name('login');
    Route::post('/login', [AuthenticatedSessionController::class, 'store'])
        ->middleware('throttle:login')
        ->name('login.store');
});

Route::post('/logout', [AuthenticatedSessionController::class, 'destroy'])
    ->middleware('auth:web')
    ->name('logout');
