<?php

use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\ExportController;
use App\Http\Controllers\ProductQrController;
use App\Http\Controllers\ScanController;
use App\Http\Middleware\EnsureUserIsAdmin;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::middleware('guest')->group(function (): void {
    Route::get('/login', [LoginController::class, 'showLoginForm'])->name('login');
    Route::post('/login', [LoginController::class, 'login'])->name('login.submit');
});

Route::middleware('auth')->post('/logout', function (Request $request) {
    $request->session()->invalidate();
    $request->session()->regenerateToken();

    return redirect()->route('login');
})->name('logout');

Route::middleware(['auth', EnsureUserIsAdmin::class])->prefix('admin')->name('admin.')->group(function (): void {
    Route::get('/qr/products/{product}', [ProductQrController::class, 'download'])
        ->name('product.qr.download')
        ->scopeBindings();
    Route::get('/export/products', [ExportController::class, 'products'])
        ->name('export.products');
    Route::get('/export/transactions', [ExportController::class, 'transactions'])
        ->name('export.transactions');
});

Route::middleware('auth')->prefix('scan')->name('scan.')->group(function (): void {
    Route::get('/', [ScanController::class, 'index'])->name('index');
    Route::get('/{product}/sell', [ScanController::class, 'sellForm'])->name('sell');
    Route::post('/{product}/sell', [ScanController::class, 'sell'])
        ->middleware('throttle:60,1')
        ->name('sell.store');
    Route::get('/{product}/restock', [ScanController::class, 'restockForm'])->name('restock');
    Route::post('/{product}/restock', [ScanController::class, 'restock'])
        ->middleware('throttle:60,1')
        ->name('restock.store');
});
