<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\DailyRecordController;
use App\Http\Controllers\CashRegisterController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\VariantController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\UserController;

/*
|--------------------------------------------------------------------------
| Web Routes - FoodTracker
|--------------------------------------------------------------------------
*/
Route::get('/', function () {
    return redirect()->route('dashboard.index');
});

// 🔐 AUTH
Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->middleware('throttle:10,1');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');


// 🔐 PROTEGIDAS
Route::middleware(['auth'])->group(function () {

    // 🏠 DASHBOARD (PRO)
    Route::prefix('dashboard')->name('dashboard.')->middleware('role:admin')->group(function () {

        Route::get('/', [DashboardController::class, 'index'])->name('index');

        Route::get('/days', [DashboardController::class, 'chartByDays'])->name('days');

    });

    // 📄 REPORT PDF
    Route::get('/report', [DashboardController::class, 'report'])
        ->middleware('role:admin')
        ->name('report');

    Route::get('/report/create', [DashboardController::class, 'reportIndex'])
        ->middleware('role:admin')
        ->name('report.create');

    // 🔐 PASSWORD
    Route::patch('/users/{user}/password', [UserController::class, 'updatePassword'])
        ->name('users.password');


    // 🧾 DAILY (admin + cashier)
    Route::prefix('daily')->name('daily.')->middleware('role:admin,cashier')->group(function () {

        Route::get('/', [DailyRecordController::class, 'index'])->name('index');

        Route::post('/', [DailyRecordController::class, 'store'])->name('store');

        // Fix #6 + #7: cargar registros existentes para una fecha dada
        Route::get('/for-date', [DailyRecordController::class, 'forDate'])->name('forDate');

        Route::get('/history', [DailyRecordController::class, 'history'])->name('history');

    });


    // 💰 CASH (solo admin)
    Route::prefix('cash')->name('cash.')->middleware('role:admin')->group(function () {

        Route::get('/', [CashRegisterController::class, 'index'])->name('index');

        Route::get('/{date}', [CashRegisterController::class, 'show'])->name('show');

        Route::put('/{date}', [CashRegisterController::class, 'update'])->name('update');

        // Fix #10: cerrar caja
        Route::post('/{date}/close', [CashRegisterController::class, 'close'])->name('close');

    });


    // 📦 PRODUCTS + VARIANTS
    Route::middleware('role:admin')->group(function () {

        Route::resource('products', ProductController::class)
            ->except(['create', 'edit', 'show']);

        Route::resource('variants', VariantController::class)
            ->except(['create', 'edit', 'show']);

        Route::get('/variants/{variant}/stock', [VariantController::class, 'stock'])
            ->name('variants.stock');
    });


    // 👥 USERS
    Route::middleware('role:admin')->group(function () {

        Route::resource('users', UserController::class)
            ->except(['show']);

    });

});