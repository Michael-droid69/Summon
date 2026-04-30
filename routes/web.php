<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\UserDashboardController;
use App\Http\Controllers\ItemController;
use App\Http\Controllers\BorrowController;
use App\Http\Controllers\ExtensionRequestController;
use App\Http\Controllers\Admin\DashboardController as AdminDashboard;
use App\Http\Controllers\Admin\InventoryController;
use App\Http\Controllers\Admin\BorrowsController as AdminBorrows;
use App\Http\Controllers\Admin\ApprovalController;

// -----------------------------------------------
// Public redirect — go to catalog if logged in
// -----------------------------------------------
Route::get('/', function () {
    return redirect()->route('items.index');
});

// -----------------------------------------------
// USER ROUTES — must be logged in
// -----------------------------------------------
Route::middleware(['auth'])->group(function () {

    // User dashboard — my borrows
    Route::get('/dashboard', [UserDashboardController::class, 'index'])
        ->name('dashboard');

    // Item catalog + detail
    Route::get('/items', [ItemController::class, 'index'])->name('items.index');
    Route::get('/items/{item}', [ItemController::class, 'show'])->name('items.show');

    // Borrow and return actions
    Route::post('/borrow/{item}', [BorrowController::class, 'store'])->name('borrow.store');
    Route::post('/return/{borrow}', [BorrowController::class, 'return'])->name('borrow.return');

    Route::get('/extension/{borrow}',  [ExtensionRequestController::class, 'show'])->name('extension.show');
Route::post('/extension/{borrow}', [ExtensionRequestController::class, 'store'])->name('extension.store');
    // Route::post('/extension/{borrow}', [ExtensionRequestController::class, 'store'])
    //     ->name('extension.store');
});

// -----------------------------------------------
// ADMIN ROUTES — must be logged in AND is_admin
// -----------------------------------------------
Route::middleware(['auth', 'admin'])->prefix('admin')->name('admin.')->group(function () {

    Route::get('/dashboard', [AdminDashboard::class, 'index'])->name('dashboard');
    Route::get('/borrows', [AdminBorrows::class, 'index'])->name('borrows');
    Route::get('/inventory', [InventoryController::class, 'index'])->name('inventory');
    Route::post('/inventory', [InventoryController::class, 'store'])->name('inventory.store');
    Route::delete('/inventory/{item}', [InventoryController::class, 'destroy'])->name('inventory.destroy');
    Route::get('/approvals', [ApprovalController::class, 'index'])->name('approvals');
    Route::post('/approvals/{extensionRequest}/approve', [ApprovalController::class, 'approve'])->name('approvals.approve');
    Route::post('/approvals/{extensionRequest}/reject', [ApprovalController::class, 'reject'])->name('approvals.reject');
});

require __DIR__.'/auth.php';