<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Auth\IndexController as AuthIndexController;
use App\Http\Controllers\Admin\DashboardController as AdminDashboardController;

use App\Http\Controllers\Admin\LegalCaseController as AdminLegalCaseController;
use App\Http\Controllers\Admin\CaseSessionController as AdminCaseSessionController;
use App\Http\Controllers\Admin\ReceiptVoucherController as AdminReceiptVoucherController;
use App\Http\Controllers\Admin\ReportController as AdminReportController;


// routes/web.php
Route::get('/', fn() => view('welcome'))->name('welcome');

// فقط عرض صفحة تسجيل الدخول
Route::get('/login', [AuthIndexController::class, 'login'])->name('login');


// فقط عرض صفحة تسجيل الخروج
Route::post('/logout', [AuthIndexController::class, 'logout'])->name('logout');



// routes of admin panel
Route::middleware(['auth'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/dashboard', [AdminDashboardController::class, 'index'])->name('dashboard');
    // صفحة الإعدادات (تغيير البريد وكلمة المرور)
    Route::get('/settings', [AuthIndexController::class, 'settings'])->name('settings');

    // Legal Cases Routes
    Route::prefix('cases')->name('cases.')->group(function () {
        Route::get('/', [AdminLegalCaseController::class, 'index'])->name('index');
        Route::get('/create', [AdminLegalCaseController::class, 'create'])->name('create');
        Route::get('/{id}/edit', [AdminLegalCaseController::class, 'edit'])->name('edit');

        //archive
        Route::get('/archive', [AdminLegalCaseController::class, 'archive'])->name('archive');
    });

    // Case Sessions Routes
    Route::prefix('case/sessions')->name('case.sessions.')->group(function () {
        Route::get('/', [AdminCaseSessionController::class, 'index'])->name('index');
    });


    // Receipt Vouchers Routes
    Route::prefix('receipt-vouchers')->name('receipt.vouchers.')->group(function () {
        Route::get('/', [AdminReceiptVoucherController::class, 'ReceiptVoucher'])->name('index');
        Route::get('/general', [AdminReceiptVoucherController::class, 'GeneralReceiptVoucher'])->name('general.index');
    });

    // Payment Vouchers Routes
    Route::prefix('payment-vouchers')->name('payment.vouchers.')->group(function () {
        Route::get('/', [AdminReceiptVoucherController::class, 'paymentVouchers'])->name('index');
        Route::get('/general', [AdminReceiptVoucherController::class, 'GeneralPaymentVouchers'])->name('general.index');
    });

    // Price Offer Table Routes
    Route::prefix('price-offer')->name('price.offer.')->group(function () {
        Route::get('/', [AdminReceiptVoucherController::class, 'PriceOfferTable'])->name('index');
    });

    // Alarms Routes
    Route::prefix('alarms')->name('alarms.')->group(function () {
        Route::get('/', [AdminReceiptVoucherController::class, 'Alarms'])->name('index');
    });

    // Invoices Routes
    Route::prefix('invoices')->name('invoices.')->group(function () {
        Route::get('/', [AdminReceiptVoucherController::class, 'Invoice'])->name('index');
        Route::get('/{invoiceId}', [AdminReceiptVoucherController::class, 'InvoiceShow'])->name('show');
    });


    // Reports Routes
    Route::prefix('reports')->name('reports.')->group(function () {
        //cases
        Route::get('/cases', [AdminReportController::class, 'ReportCases'])->name('cases');
        Route::get('/cases/print', [AdminReportController::class, 'printCasesReport'])->name('cases.print');

        //ReceiptVoucher
        Route::get('/receipt-vouchers', [AdminReportController::class, 'ReportReceiptVouchers'])->name('receipt.vouchers');
        Route::get('/receipt-vouchers/print', [AdminReportController::class, 'printReceiptVouchersReport'])->name('receipt.vouchers.print');

        //general-receipt-vouchers
        Route::get('/general-receipt-vouchers', [AdminReportController::class, 'ReportGeneralReceiptVouchers'])->name('general.receipt.vouchers');
        Route::get('/general-receipt-vouchers/print', [AdminReportController::class, 'printGeneralReceiptVouchersReport'])->name('general.receipt.vouchers.print');

        //payment-vouchers
        Route::get('/payment-vouchers', [AdminReportController::class, 'ReportPaymentVouchers'])->name('payment.vouchers');
        Route::get('/payment-vouchers/print', [AdminReportController::class, 'printPaymentVouchersReport'])->name('payment.vouchers.print');

        //general-payment-vouchers
        Route::get('/general-payment-vouchers', [AdminReportController::class, 'ReportGeneralPaymentVouchers'])->name('general.payment.vouchers');
        Route::get('/general-payment-vouchers/print', [AdminReportController::class, 'printGeneralPaymentVouchersReport'])->name('general.payment.vouchers.print');

        //ReportDebts
        Route::get('/debts', [AdminReportController::class, 'ReportDebts'])->name('debts');
        Route::get('/debts/print', [AdminReportController::class, 'printDebtsReport'])->name('debts.print');

        // balances
        Route::get('/balances', [AdminReportController::class, 'ReportOutstandingBalances'])->name('balances');
        Route::get('/balances/print', [AdminReportController::class, 'printOutstandingBalancesReport'])->name('balances.print');

        //case profits
        Route::get('/case/profits', [AdminReportController::class, 'ReportCaseProfits'])->name('case.profits');
        Route::get('/case/profits/print', [AdminReportController::class, 'printCaseProfitsReport'])->name('case.profits.print');
    });
});
