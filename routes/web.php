<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\ScanController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\WmsController;
use App\Http\Middleware\EnsureRole;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\DeviceTokenController;

// ---------- Login (tamu) ----------
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->middleware('throttle:10,1');
});

// ---------- Harus login ----------
Route::middleware('auth')->group(function () {
    Route::get('/', [AuthController::class, 'home']);
    Route::post('/logout', [AuthController::class, 'logout']);
    Route::post('/device-token', [DeviceTokenController::class, 'store'])
        ->name('device-token.store');

    // ===== ADMIN PUSAT + ADMIN GUDANG CABANG: dashboard, master, transaksi, laporan =====
    // Pembatasan per gudang (hanya boleh menulis di gudang tugas) dicek di WmsController.
    Route::middleware(EnsureRole::class . ':admin,admin_gudang')->group(function () {
        Route::get('/admin', [WmsController::class, 'index']);

        Route::prefix('api')->group(function () {
            Route::get('/state', [WmsController::class, 'state']);
            Route::post('/parts', [WmsController::class, 'storePart']);
            Route::put('/parts/{id}', [WmsController::class, 'updatePart']);
            Route::post('/transactions', [WmsController::class, 'storeTransaction']);

            // Konfirmasi pengiriman mutasi (hak akses dicek di StockService)
            Route::post('/transfers/{id}/receive', [WmsController::class, 'receiveTransfer']);
            Route::post('/transfers/{id}/cancel', [WmsController::class, 'cancelTransfer']);

            // Pengguna: Admin Pusat semua, Admin Gudang Cabang hanya gudangnya (dicek di UserController)
            Route::get('/users', [UserController::class, 'index']);
            Route::post('/users', [UserController::class, 'store']);
            Route::put('/users/{id}', [UserController::class, 'update']);
        });
    });

    // ===== MEKANIK: hanya halaman scan pengeluaran =====
    Route::middleware(EnsureRole::class . ':mekanik')->group(function () {
        Route::get('/scan', [ScanController::class, 'index']);

        Route::prefix('api/scan')->group(function () {
            Route::get('/state', [ScanController::class, 'state']);
            Route::post('/out', [ScanController::class, 'out']);
        });
    });
});
