<?php

use App\Http\Controllers\Admin;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\BudgetController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\NotificationController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\ReportController;
use App\Http\Controllers\SavingsController;
use App\Http\Controllers\TransactionController;
use App\Http\Controllers\WalletController;
use Illuminate\Support\Facades\Route;

Route::middleware('guest')->group(function () {
    Route::view('/', 'auth.splash')->name('splash');
    Route::view('/masuk', 'auth.login')->name('login');
    Route::post('/masuk', [AuthController::class, 'login']);
    Route::view('/daftar', 'auth.register')->name('register');
    Route::post('/daftar', [AuthController::class, 'register'])->middleware('throttle:10,1');
});

Route::middleware(['auth', 'active'])->group(function () {
    Route::post('/keluar', [AuthController::class, 'logout'])->name('logout');

    Route::get('/profil', [ProfileController::class, 'edit'])->name('profile');
    Route::put('/profil', [ProfileController::class, 'update'])->name('profile.update');
    Route::put('/profil/sandi', [ProfileController::class, 'password'])->name('profile.password');
    Route::get('/profil/foto', [ProfileController::class, 'photo'])->name('profile.photo');

    Route::middleware('role:user')->group(function () {
        Route::get('/beranda', HomeController::class)->name('home');

        Route::get('/transaksi', [TransactionController::class, 'index'])->name('transactions.index');
        Route::get('/transaksi/tambah', [TransactionController::class, 'create'])->name('transactions.create');
        Route::post('/transaksi', [TransactionController::class, 'store'])->name('transactions.store');
        Route::get('/transaksi/{transaction}', [TransactionController::class, 'show'])->name('transactions.show');
        Route::put('/transaksi/{transaction}', [TransactionController::class, 'update'])->name('transactions.update');
        Route::delete('/transaksi/{transaction}', [TransactionController::class, 'destroy'])->name('transactions.destroy');

        Route::get('/budget', [BudgetController::class, 'index'])->name('budgets.index');
        Route::get('/budget/atur', [BudgetController::class, 'edit'])->name('budgets.edit');
        Route::put('/budget', [BudgetController::class, 'update'])->name('budgets.update');

        Route::get('/budget/tabungan', [SavingsController::class, 'index'])->name('savings.index');
        Route::post('/budget/tabungan', [SavingsController::class, 'store'])->name('savings.store');
        Route::put('/budget/tabungan/{goal}', [SavingsController::class, 'update'])->name('savings.update');
        Route::delete('/budget/tabungan/{goal}', [SavingsController::class, 'destroy'])->name('savings.destroy');
        Route::post('/budget/tabungan/{goal}/setoran', [SavingsController::class, 'deposit'])->name('savings.deposit');
        Route::delete('/budget/tabungan/{goal}/setoran/{deposit}', [SavingsController::class, 'cancelDeposit'])
            ->scopeBindings()->name('savings.deposit.cancel');

        Route::get('/laporan', [ReportController::class, 'index'])->name('reports.index');
        Route::get('/laporan/pdf', [ReportController::class, 'pdf'])->name('reports.pdf');

        Route::post('/dompet', [WalletController::class, 'store'])->name('wallets.store');
        Route::put('/dompet/{wallet}', [WalletController::class, 'update'])->name('wallets.update');
        Route::delete('/dompet/{wallet}', [WalletController::class, 'destroy'])->name('wallets.destroy');

        Route::get('/notifikasi', [NotificationController::class, 'index'])->name('notifications.index');
        Route::post('/notifikasi/dibaca', [NotificationController::class, 'readAll'])->name('notifications.read');
    });

    Route::middleware('role:admin')->prefix('admin')->name('admin.')->group(function () {
        Route::get('/', Admin\DashboardController::class)->name('dashboard');

        Route::get('/pengguna', [Admin\UserController::class, 'index'])->name('users.index');
        Route::get('/pengguna/{user}', [Admin\UserController::class, 'show'])->name('users.show');
        Route::put('/pengguna/{user}/status', [Admin\UserController::class, 'toggle'])->name('users.toggle');
        Route::put('/pengguna/{user}/sandi', [Admin\UserController::class, 'resetPassword'])->name('users.password');

        Route::get('/kategori', [Admin\CategoryController::class, 'index'])->name('categories.index');
        Route::post('/kategori', [Admin\CategoryController::class, 'store'])->name('categories.store');
        Route::put('/kategori/{category}', [Admin\CategoryController::class, 'update'])->name('categories.update');
        Route::put('/kategori/{category}/status', [Admin\CategoryController::class, 'toggle'])->name('categories.toggle');
    });
});
