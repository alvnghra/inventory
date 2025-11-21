<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\ItemController;
use App\Http\Controllers\LocationController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\DepoController;
use App\Http\Controllers\WithdrawController;
use App\Http\Controllers\TransactionController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\TransactionApprovalController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "web" middleware group. Make something great!
|
*/

// Auth Routes
Route::get('/', [AuthController::class, 'showLoginForm']);
Route::get('/login', [AuthController::class, 'showLoginForm'])->name('login');
Route::post('/login', [AuthController::class, 'login']);
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// Protected Routes
Route::middleware(['auth'])->group(function () {
    // Dashboard
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    
    // Debug route untuk melihat semua route
    Route::get('/routes', function () {
        $routes = collect(Route::getRoutes())->map(function ($route) {
            return [
                'method' => $route->methods(),
                'uri' => $route->uri(),
                'name' => $route->getName(),
                'action' => $route->getActionName(),
            ];
        });
        
        return response()->json($routes);
    })->middleware('admin');
    
    // User Management (Admin only)
    Route::middleware(['role:admin,superadmin'])->group(function () {
        // User Management
        Route::resource('users', UserController::class);
        Route::put('/users/{user}/password', [UserController::class, 'updatePassword'])->name('users.updatePassword');
        Route::get('/users/{user}/password', [UserController::class, 'editPassword'])->name('users.password.edit');
        Route::get('/users/{user}/confirm-delete', [UserController::class, 'confirmDelete'])->name('users.confirm-delete');
        
        // Location Management
        Route::resource('locations', LocationController::class);
        
        // Admin-only Item operations
        Route::get('/items/create', [ItemController::class, 'create'])->name('items.create');
        Route::post('/items', [ItemController::class, 'store'])->name('items.store');
        Route::get('/items/{item}/edit', [ItemController::class, 'edit'])->name('items.edit');
        Route::put('/items/{item}', [ItemController::class, 'update'])->name('items.update');
        Route::delete('/items/{item}', [ItemController::class, 'destroy'])->name('items.destroy');
        
        // Admin-only Transaction Management
        Route::get('/transactions', [TransactionController::class, 'index'])->name('transactions.index');
        Route::get('/transactions/create', [TransactionController::class, 'create'])->name('transactions.create');
        Route::get('/transactions/report', [TransactionController::class, 'report'])->name('transactions.report');
        
        // Transaction Approvals (Admin only)
        Route::get('/approvals', [TransactionApprovalController::class, 'index'])->name('approvals.index');
        Route::get('/approvals/{transaction}', [TransactionApprovalController::class, 'show'])->name('approvals.show');
        
        // Approval action routes - support both GET and POST for compatibility
        Route::match(['get', 'post'], '/approvals/{transaction}/approve', [TransactionApprovalController::class, 'approve'])->name('approvals.approve');
        Route::match(['get', 'post'], '/approvals/{transaction}/reject', [TransactionApprovalController::class, 'reject'])->name('approvals.reject');
    });
    
    // Super Admin Only Routes
    Route::middleware('superadmin')->group(function () {
        // System Settings
        Route::get('/system-settings', [UserController::class, 'systemSettings'])->name('system.settings');
        Route::put('/system-settings', [UserController::class, 'updateSystemSettings'])->name('system.settings.update');
        
        // Role Management
        Route::resource('roles', 'App\Http\Controllers\RoleController');
        
        // System Logs
        Route::get('/activity-logs', [UserController::class, 'activityLogs'])->name('activity.logs');
    });
    
    // Routes accessible to all authenticated users (Admin and Staff)
    
    // Items (Brangkas) - Read-only for staff
    Route::get('/items', [ItemController::class, 'index'])->name('items.index');
    Route::get('/items/{item}', [ItemController::class, 'show'])->name('items.show');
    
    // Depo Barang - Staff can add but not edit/delete
    Route::get('/depo', [DepoController::class, 'index'])->name('depo.index');
    Route::get('/depo/create', [DepoController::class, 'create'])->name('depo.create');
    Route::post('/depo', [DepoController::class, 'store'])->name('depo.store');
    Route::get('/depo/items-by-location', [DepoController::class, 'getItemsByLocation'])->name('depo.items-by-location');
    Route::get('/depo/{transaction}', [DepoController::class, 'show'])->name('depo.show');
    
    // Withdraw Barang - Staff can add but not edit/delete
    Route::get('/withdraw', [WithdrawController::class, 'index'])->name('withdraw.index');
    Route::get('/withdraw/create', [WithdrawController::class, 'create'])->name('withdraw.create');
    Route::post('/withdraw', [WithdrawController::class, 'store'])->name('withdraw.store');
    Route::get('/withdraw/items-by-location', [WithdrawController::class, 'getItemsByLocation'])->name('withdraw.items-by-location');
    Route::get('/withdraw/{transaction}', [WithdrawController::class, 'show'])->name('withdraw.show');
    Route::get('/withdraw/{transaction}/approve', [WithdrawController::class, 'approve'])->name('withdraw.approve');

    // Transaction routes for all users
    Route::post('/transactions', [TransactionController::class, 'store'])->name('transactions.store');
    Route::get('/transactions/history', [TransactionController::class, 'history'])->name('transactions.history');
    Route::get('/transactions/{transaction}', [TransactionController::class, 'show'])->name('transactions.show');
    Route::get('/transactions/{transaction}/details', [TransactionController::class, 'details'])->name('transactions.details');

    // Profile routes
    Route::get('/profile', [ProfileController::class, 'show'])->name('profile.show');
    Route::put('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::put('/profile/password', [ProfileController::class, 'updatePassword'])->name('profile.updatePassword');
});
