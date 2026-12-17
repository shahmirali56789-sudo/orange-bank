<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\TransferController;
use App\Http\Controllers\DepositController;
use App\Http\Controllers\WithdrawalController;
use App\Http\Controllers\AdminDashboardController;
use App\Http\Controllers\AdminDepositController;
use App\Http\Controllers\AdminWithdrawalController;
use App\Http\Controllers\BillPaymentController;
use App\Http\Controllers\StatementsController;
use App\Http\Controllers\SavingsGoalController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\CardController;
use App\Http\Controllers\PublicPageController;

// --- 2FA Controllers Import (Ye add kiya hai) ---
use App\Http\Controllers\TwoFactorController;
use App\Http\Controllers\Auth\TwoFactorLoginController;

/*
|--------------------------------------------------------------------------
| PUBLIC ROUTES
|--------------------------------------------------------------------------
*/
Route::get('/', function () {
    return view('public.home');
})->name('home');

Route::get('/features', [PublicPageController::class, 'features'])->name('features');
Route::get('/cards-page', [PublicPageController::class, 'cards'])->name('cards-page');
Route::get('/security', [PublicPageController::class, 'security'])->name('security');
Route::get('/contact', [PublicPageController::class, 'contact'])->name('contact');
Route::post('/contact', [PublicPageController::class, 'storeContact'])->name('contact.store');

/*
|--------------------------------------------------------------------------
| AUTH ROUTES (Login / Register / 2FA Login)
|--------------------------------------------------------------------------
*/
Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login']);

Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
Route::post('/register', [AuthController::class, 'register']);

Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// 2FA Login Routes (OTP maangne ke liye - Auth middleware ke BAHAR)
Route::get('/2fa/login', [TwoFactorLoginController::class, 'show2FALoginForm'])->name('2fa.login.form');
Route::post('/2fa/login', [TwoFactorLoginController::class, 'verify2FALogin'])->name('2fa.login.verify');

/*
|--------------------------------------------------------------------------
| CUSTOMER ROUTES (Protected by Auth)
|--------------------------------------------------------------------------
*/
Route::middleware('auth')->group(function () {
       
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    
    // 2FA Enable/Disable Routes (Sahi jagah: auth ke andar, lekin customer prefix ke bahar)
    Route::get('/2fa/enable', [TwoFactorController::class, 'enable2FA'])->name('2fa.enable');
    Route::post('/2fa/verify', [TwoFactorController::class, 'verify2FA'])->name('2fa.verify');

    Route::prefix('customer')->name('customer.')->group(function () {
         // KYC Routes
        Route::get('/kyc', [App\Http\Controllers\KycController::class, 'index'])->name('kyc.index');
        Route::post('/kyc', [App\Http\Controllers\KycController::class, 'store'])->name('kyc.store');
        // Transfers
        Route::get('/transfers', [TransferController::class, 'index'])->name('transfers.index');
        Route::get('/transfers/create', [TransferController::class, 'create'])->name('transfers.create');
        Route::post('/transfers', [TransferController::class, 'store'])->name('transfers.store');

        // Deposits
        Route::get('/deposits', [DepositController::class, 'index'])->name('deposits.index');
        Route::get('/deposits/create', [DepositController::class, 'create'])->name('deposits.create');
        Route::post('/deposits', [DepositController::class, 'store'])->name('deposits.store');

        // Withdrawals
        Route::get('/withdrawals', [WithdrawalController::class, 'index'])->name('withdrawals.index');
        Route::get('/withdrawals/create', [WithdrawalController::class, 'create'])->name('withdrawals.create');
        Route::post('/withdrawals', [WithdrawalController::class, 'store'])->name('withdrawals.store');

        // Bill Payments
        Route::get('/bills', [BillPaymentController::class, 'index'])->name('bills.index');
        Route::get('/bills/create', [BillPaymentController::class, 'create'])->name('bills.create');
        Route::post('/bills', [BillPaymentController::class, 'store'])->name('bills.store');

        // Statements
        Route::get('/statements', [StatementsController::class, 'index'])->name('statements.index');

        // Savings Goals
        Route::get('/savings', [SavingsGoalController::class, 'index'])->name('savings.index');
        Route::post('/savings', [SavingsGoalController::class, 'store'])->name('savings.store');
        Route::post('/savings/{id}/add', [SavingsGoalController::class, 'addFunds'])->name('savings.add');

        // Profile
        Route::get('/profile', [ProfileController::class, 'index'])->name('profile.index');
        Route::put('/profile', [ProfileController::class, 'update'])->name('profile.update');
        Route::post('/profile/pin', [ProfileController::class, 'setPin'])->name('profile.pin');

        // My Cards
        Route::get('/cards', [CardController::class, 'index'])->name('cards.index');
        Route::post('/cards', [CardController::class, 'store'])->name('cards.store');
        Route::post('/cards/{id}/freeze', [CardController::class, 'toggleFreeze'])->name('cards.freeze');
    });
});

/*
|--------------------------------------------------------------------------
| ADMIN ROUTES
|--------------------------------------------------------------------------
*/
Route::middleware(['auth', 'admin'])->prefix('admin')->name('admin.')->group(function () {
    
    Route::get('/dashboard', [AdminDashboardController::class, 'index'])->name('dashboard');
    
    Route::get('/deposits', [AdminDepositController::class, 'index'])->name('deposits.index');
    Route::post('/deposits/{id}/approve', [AdminDepositController::class, 'approve'])->name('deposits.approve');
    Route::post('/deposits/{id}/reject', [AdminDepositController::class, 'reject'])->name('deposits.reject');
    
    Route::get('/withdrawals', [AdminWithdrawalController::class, 'index'])->name('withdrawals.index');
    Route::post('/withdrawals/{id}/approve', [AdminWithdrawalController::class, 'approve'])->name('withdrawals.approve');
    Route::post('/withdrawals/{id}/reject', [AdminWithdrawalController::class, 'reject'])->name('withdrawals.reject');
        // KYC Routes (Admin)
    Route::get('/kyc', [App\Http\Controllers\AdminKycController::class, 'index'])->name('kyc.index');
    Route::post('/kyc/{id}/approve', [App\Http\Controllers\AdminKycController::class, 'approve'])->name('kyc.approve');
    Route::post('/kyc/{id}/reject', [App\Http\Controllers\AdminKycController::class, 'reject'])->name('kyc.reject');
            // Support Ticket Routes
        Route::get('/tickets', [App\Http\Controllers\CustomerTicketController::class, 'index'])->name('tickets.index');
        Route::get('/tickets/create', [App\Http\Controllers\CustomerTicketController::class, 'create'])->name('tickets.create');
        Route::post('/tickets', [App\Http\Controllers\CustomerTicketController::class, 'store'])->name('tickets.store');
        
});