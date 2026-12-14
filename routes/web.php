<?php

use App\Http\Controllers\AlatMusikController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\PublicController;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Storage;

// Storefront Publik Auralis Acoustics
Route::get('/', [PublicController::class, 'index'])->name('home');
Route::get('/products', [PublicController::class, 'products'])->name('public.products');
Route::get('/products/{id}', [PublicController::class, 'show'])->name('public.show');
Route::get('/detail/{id}', [PublicController::class, 'show'])->name('public.detail');
Route::get('/track', [OrderController::class, 'track'])->name('orders.track');
Route::post('/orders', [OrderController::class, 'store'])->name('orders.store');
Route::get('/media', function (\Illuminate\Http\Request $request) {
    $path = ltrim((string) $request->query('path', ''), '/');
    $disk = Storage::disk('public');
    abort_if($path === '' || ! $disk->exists($path), 404);

    return $disk->response($path);
})->name('media.show');

// Autentikasi Portal Admin (hanya diakses via /admin redirect atau /login langsung)
Route::get('/login', [AuthController::class, 'showLogin'])->name('login')->middleware('guest');
Route::post('/login', [AuthController::class, 'login'])->name('login.process')->middleware('guest');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout')->middleware('auth');

// Backend Admin (Terproteksi Auth)
Route::middleware('auth')->prefix('admin')->name('admin.')->group(function () {
    Route::get('/', fn () => redirect()->route('admin.alat-musik.index'))->name('dashboard');
    Route::get('/alat-musik/export-pdf', [AlatMusikController::class, 'exportPdf'])->name('alat-musik.pdf');
    Route::resource('alat-musik', AlatMusikController::class)->parameters([
        'alat-musik' => 'alatMusik',
    ]);

    Route::get('/orders', [OrderController::class, 'index'])->name('orders.index');
    Route::patch('/orders/{order}/status', [OrderController::class, 'updateStatus'])->name('orders.status');
    Route::delete('/orders/{order}', [OrderController::class, 'destroy'])->name('orders.destroy');
});
