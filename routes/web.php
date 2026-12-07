<?php

use App\Http\Controllers\AchievementController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\EcoLedgerController;
use App\Http\Controllers\InventoryCategoryController;
use App\Http\Controllers\InventoryItemController;
use App\Http\Controllers\InventoryMutationController;
use App\Http\Controllers\RayonController;
use App\Http\Controllers\ReportController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\WasteCategoryController;
use App\Http\Controllers\WasteTransactionController;
use Illuminate\Support\Facades\Route;

Route::get('/', [AuthController::class, 'showLogin']);
Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->name('login.attempt');
Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
Route::post('/register', [AuthController::class, 'register'])->name('register.store');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

Route::middleware('auth')->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    Route::get('/eco-ledgers', [EcoLedgerController::class, 'index'])->name('eco-ledgers.index');
    Route::get('/eco-ledgers/export-pdf', [EcoLedgerController::class, 'exportPdf'])->name('eco-ledgers.export-pdf');
    Route::get('/achievements', [AchievementController::class, 'index'])->name('achievements.index');

    Route::middleware('role:admin')->group(function () {
        Route::post('/waste-transactions/{waste_transaction}/void', [WasteTransactionController::class, 'void'])
            ->whereNumber('waste_transaction')
            ->name('waste-transactions.void');

        Route::resource('inventory-items', InventoryItemController::class)
            ->only(['create', 'store', 'edit', 'update']);

        Route::resource('users', UserController::class)
            ->only(['index', 'create', 'store', 'show', 'edit', 'update']);

        Route::get('/rayons', [RayonController::class, 'index'])->name('rayons.index');
        Route::get('/reports', [ReportController::class, 'index'])->name('reports.index');

        Route::resource('waste-categories', WasteCategoryController::class)
            ->only(['index', 'store', 'edit', 'update', 'destroy']);

        Route::resource('inventory-categories', InventoryCategoryController::class)
            ->only(['index', 'store']);
    });

    Route::middleware('role:admin,petugas')->group(function () {
        Route::get('/waste-transactions/students/search', [WasteTransactionController::class, 'searchStudents'])
            ->name('waste-transactions.students.search');

        Route::resource('waste-transactions', WasteTransactionController::class)
            ->only(['index', 'create', 'store']);

        Route::get('/inventory-items', [InventoryItemController::class, 'index'])
            ->name('inventory-items.index');
        Route::get('/inventory-items/{inventory_item}', [InventoryItemController::class, 'show'])
            ->whereNumber('inventory_item')
            ->name('inventory-items.show');

        Route::resource('inventory-mutations', InventoryMutationController::class)
            ->only(['index', 'create', 'store', 'show']);
    });

    Route::get('/waste-transactions/{waste_transaction}', [WasteTransactionController::class, 'show'])
        ->whereNumber('waste_transaction')
        ->name('waste-transactions.show');

    Route::get('/rayons/{rayon}', [RayonController::class, 'show'])
        ->middleware('role:admin,pembimbing')
        ->whereNumber('rayon')
        ->name('rayons.show');
});
