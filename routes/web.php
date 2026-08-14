<?php

use App\Http\Controllers\Admin\CategoryController as AdminCategoryController;
use App\Http\Controllers\Admin\LoanController as AdminLoanController;
use App\Http\Controllers\Admin\UnitController as AdminUnitController;
use App\Http\Controllers\Admin\UserController as AdminUserController;
use App\Http\Controllers\Admin\AuditController as AdminAuditController;
use App\Http\Controllers\Admin\ThemeController as AdminThemeController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\LoanController;
use App\Http\Controllers\NotificationController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\RecommendController;
use App\Http\Controllers\UnitController;
use Illuminate\Support\Facades\Route;

// Landing page publik -> arahkan ke halaman unit / login
Route::get('/', function () {
    return redirect()->route('login');
});

// ------------------- Guest (belum login) -------------------
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login']);
    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [AuthController::class, 'register']);
});

Route::post('/logout', [AuthController::class, 'logout'])->middleware('auth')->name('logout');

// ------------------- User & Admin (harus login) -------------------
Route::middleware('auth')->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'user'])->name('dashboard');

    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::put('/profile', [ProfileController::class, 'update'])->name('profile.update');

    Route::get('/units', [UnitController::class, 'index'])->name('units.index');
    Route::get('/units/{unit}', [UnitController::class, 'show'])->name('units.show');

    Route::get('/recommend', [RecommendController::class, 'index'])->name('recommend.index');

    Route::get('/notifications', [NotificationController::class, 'index'])->name('notifications.index');

    Route::get('/loans', [LoanController::class, 'index'])->name('loans.index');
    Route::get('/loans/create', [LoanController::class, 'create'])->name('loans.create');
    Route::post('/loans', [LoanController::class, 'store'])->name('loans.store');
    Route::get('/loans/{loan}/invoice', [LoanController::class, 'invoice'])->name('loans.invoice');
});

// ------------------- Admin only -------------------
Route::middleware(['auth', 'admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'admin'])->name('dashboard');

    Route::resource('categories', AdminCategoryController::class)->except(['show']);
    Route::resource('themes', AdminThemeController::class)->except(['show']);
    Route::resource('units', AdminUnitController::class)->except(['show']);
    Route::resource('users', AdminUserController::class)->except(['show']);

    Route::get('/loans', [AdminLoanController::class, 'index'])->name('loans.index');
    Route::get('/loans/history', [AdminLoanController::class, 'history'])->name('loans.history');
    Route::get('/loans/{loan}/return', [AdminLoanController::class, 'showReturnForm'])->name('loans.returnForm');
    Route::post('/loans/{loan}/return', [AdminLoanController::class, 'processReturn'])->name('loans.return');
    Route::get('/loans/{loan}/invoice', [AdminLoanController::class, 'invoice'])->name('loans.invoice');
    Route::post('/loans/{loan}/mark-paid', [AdminLoanController::class, 'markPaid'])->name('loans.markPaid');
    Route::post('/loans/{loan}/mark-unpaid', [AdminLoanController::class, 'markUnpaid'])->name('loans.markUnpaid');

    Route::get('/audit', [AdminAuditController::class, 'index'])->name('audit.index');
});
