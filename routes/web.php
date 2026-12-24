<?php

use App\Http\Controllers\AdminController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\BudgetController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\GoalController;
use App\Http\Controllers\LaundryController;
use App\Http\Controllers\NeedController;
use App\Http\Controllers\PremiumController;
use App\Http\Controllers\ReportController;
use App\Http\Controllers\TransactionController;
use Illuminate\Support\Facades\Route;

// Halaman depan (promosi) untuk tamu; pengguna yang sudah masuk langsung ke beranda aplikasi.
Route::get('/', fn () => auth()->check() ? redirect()->route('dashboard') : view('landing'))->name('home');

Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login']);
    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [AuthController::class, 'register']);
});

Route::middleware(['auth', \App\Http\Middleware\EnsureUserIsActive::class])->group(function () {
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

    Route::get('/dashboard', DashboardController::class)->name('dashboard');

    Route::get('/transactions', [TransactionController::class, 'index'])->name('transactions.index');
    Route::post('/transactions', [TransactionController::class, 'store'])->name('transactions.store');
    Route::patch('/transactions/{transaction}', [TransactionController::class, 'update'])->name('transactions.update');
    Route::delete('/transactions/{transaction}', [TransactionController::class, 'destroy'])->name('transactions.destroy');

    Route::put('/budget', [BudgetController::class, 'update'])->name('budget.update');

    Route::get('/needs', [NeedController::class, 'index'])->name('needs.index');
    Route::post('/needs', [NeedController::class, 'store'])->name('needs.store');
    Route::patch('/needs/{need}/purchase', [NeedController::class, 'purchase'])->name('needs.purchase');
    Route::delete('/needs/{need}', [NeedController::class, 'destroy'])->name('needs.destroy');

    Route::post('/laundry', [LaundryController::class, 'store'])->name('laundry.store');
    Route::delete('/laundry/{laundry}', [LaundryController::class, 'destroy'])->name('laundry.destroy');

    Route::get('/goals', [GoalController::class, 'index'])->name('goals.index');
    Route::post('/goals', [GoalController::class, 'store'])->name('goals.store');
    Route::post('/goals/{goal}/deposits', [GoalController::class, 'deposit'])->name('goals.deposit');
    Route::post('/goals/{goal}/challenge', [GoalController::class, 'challenge'])->name('goals.challenge');
    Route::delete('/goals/{goal}', [GoalController::class, 'destroy'])->name('goals.destroy');
    Route::patch('/challenges/{challenge}', [GoalController::class, 'toggleChallenge'])->name('challenges.toggle');

    Route::get('/premium', [PremiumController::class, 'show'])->name('premium');
    Route::post('/premium/activate', [PremiumController::class, 'activate'])->name('premium.activate');
    Route::post('/premium/checkout', [PremiumController::class, 'checkout'])->name('premium.checkout');
    Route::get('/payments/finish', [PremiumController::class, 'finish'])->name('payments.finish');
    Route::get('/reports/monthly', [ReportController::class, 'monthly'])->name('reports.monthly');
});

// Panel admin: hanya akun dengan role admin. Admin tidak bisa membuka isi transaksi pribadi pengguna.
Route::middleware(['auth', \App\Http\Middleware\EnsureUserIsActive::class, \App\Http\Middleware\EnsureAdmin::class])
    ->prefix('admin')->name('admin.')->group(function () {
        Route::get('/', [AdminController::class, 'dashboard'])->name('dashboard');
        Route::get('/users', [AdminController::class, 'users'])->name('users');
        Route::post('/users/{user}/premium', [AdminController::class, 'grantPremium'])->name('users.premium');
        Route::delete('/users/{user}/premium', [AdminController::class, 'revokePremium'])->name('users.revoke');
        Route::patch('/users/{user}/active', [AdminController::class, 'toggleActive'])->name('users.active');
        Route::get('/payments', [AdminController::class, 'payments'])->name('payments');
        Route::get('/payments/export', [AdminController::class, 'exportPayments'])->name('payments.export');
    });

// Webhook Midtrans: tanpa login dan tanpa CSRF (diamankan dengan signature_key).
Route::post('/payments/notification', [PremiumController::class, 'notification'])
    ->withoutMiddleware([\Illuminate\Foundation\Http\Middleware\ValidateCsrfToken::class])
    ->name('payments.notification');
