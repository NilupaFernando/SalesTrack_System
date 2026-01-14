<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\Admin\UserController;
use App\Http\Controllers\ShopController;
use App\Http\Controllers\InvoiceController;
use Illuminate\Support\Facades\Storage;
use App\Http\Controllers\UserDashboardController;
use App\Http\Controllers\ReportController;

Route::view('/', 'welcome');

Route::view('dashboard', 'dashboard')
    ->middleware(['auth', 'verified'])
    ->name('dashboard');

Route::view('profile', 'profile')
    ->middleware(['auth'])
    ->name('profile');

Route::post('/admin/shops', [ShopController::class, 'store'])->name('shops.store');

Route::middleware('auth')->group(function () {
    Route::get('/admin/dashboard', [AdminController::class, 'dashboard'])->name('admin.dashboard');
    Route::get('/user/dashboard', [UserDashboardController::class, 'index'])->name('user.dashboard')->middleware(['auth']);
    Route::post('/admin/register-user', [AdminController::class, 'registerUser'])->name('admin.registerUser');
    Route::get('/admin/recent-users', [AdminController::class, 'recentUsers'])->name('admin.recentUsers');
    Route::get('/admin/active-users', [AdminController::class, 'activeUsers'])->name('admin.activeUsers');
    Route::get('/admin/users', [UserController::class, 'index'])->name('admin.users');
    Route::get('/admin/filter-users', [UserController::class, 'filterUsers'])->name('admin.filterUsers');
    Route::delete('/admin/users/{user}', [UserController::class, 'destroy'])->name('admin.users.destroy');
    Route::put('/admin/users/{user}', [UserController::class, 'update'])->name('admin.users.update');
    Route::get('/admin/shops', [ShopController::class, 'index'])->name('admin.shops');
    Route::get('/admin/shops/fetch', [ShopController::class, 'fetch'])->name('shops.fetch');
    Route::put('/admin/shops/{shop}', [ShopController::class, 'update'])->name('shops.update');
    Route::delete('/admin/shops/{shop}', [ShopController::class, 'destroy'])->name('shops.destroy');

    // Create Invoice Pages
    Route::get('/admin/create-invoice-user', function () {
        return view('admin.create-invoice-user');
    })->name('admin.createInvoiceUser');

    // Store Invoice Routes
    Route::post('/admin/store-invoice-user', [InvoiceController::class, 'storeuserInvoice'])->name('admin.storeInvoiceuser');

    Route::get('/admin/invoices/create', [InvoiceController::class, 'create'])->name('admin.invoices.create');
    Route::post('/admin/invoices', [InvoiceController::class, 'store'])->name('admin.invoices.store');
    Route::get('/admin/invoices', [InvoiceController::class, 'index'])->name('admin.invoices');
    Route::get('/admin/invoices/filter', [InvoiceController::class, 'filter'])->name('admin.filterInvoices');
    // Add this route for fetching invoice IDs by invoice numbers (for bulk PDF preview)
    Route::get('/admin/invoices/get-ids', [InvoiceController::class, 'getInvoiceIdsByNumbers'])->name('admin.getInvoiceIdsByNumbers');

    Route::get('/admin/invoices/{invoice}', [InvoiceController::class, 'show'])->name('admin.invoices.show');
    Route::put('/admin/invoices/{invoice}', [InvoiceController::class, 'update'])->name('admin.invoices.update');
    Route::delete('/admin/invoices/{id}', [InvoiceController::class, 'destroy'])->name('admin.invoices.destroy');
    Route::get('/invoices/{id}', [InvoiceController::class, 'show'])->name('invoices.show');
    Route::post('/invoices/{id}/update-advance', [InvoiceController::class, 'updateAdvance'])->name('invoices.updateAdvance');

    Route::get('/admin/user-invoice-pdf/{userId}', [InvoiceController::class, 'generateuserInvoicePdf'])
        ->name('admin.userInvoicePdf');

    Route::post('/user/invoices/{id}/complete', [UserDashboardController::class, 'completeOrder']);

    // Add this route for invoice statistics
    Route::get('/admin/invoice-statistics', [InvoiceController::class, 'getInvoiceStatistics'])->name('admin.invoiceStatistics');

    // Add this route for assigned invoices statistics
    Route::get('/admin/assigned-invoices-statistics', [InvoiceController::class, 'getAssignedInvoicesStatistics'])->name('admin.assignedInvoicesStatistics');

    // Add this route for fetching payment details for a specific invoice
    Route::get('/admin/invoices/{invoice}/payment-details', [InvoiceController::class, 'paymentDetails'])
        ->name('admin.invoices.paymentDetails');

    // Add this route for bulk invoice creation page
    Route::get('/admin/bulk-invoice', function () {
        return view('admin.bulk-invoice');
    })->name('admin.bulkInvoice');

    // Add this route for bulk invoice store
    Route::post('/admin/invoices/store-bulk', [InvoiceController::class, 'storeBulk'])->name('admin.invoices.storeBulk');

    // Add this route for the report page
    Route::get('/admin/report', [ReportController::class, 'index'])->name('admin.report');

    // Add this route for bulk invoice PDF preview/download
    Route::get('/admin/invoices/bulk/pdf', [InvoiceController::class, 'bulkInvoicePdf']);

    // Universal PDF generator from Blade view
    Route::get('/admin/pdf/generate', [InvoiceController::class, 'generatePdfFromBlade'])->name('admin.generatePdfFromBlade');

    // Add this route for single invoice PDF preview/download
    Route::get('/admin/invoices/single/pdf/{id}', [InvoiceController::class, 'singleInvoicePdf'])->name('admin.singleInvoicePdf');

    // Invoice PDF route
    Route::get('/admin/invoices/{id}/pdf', [InvoiceController::class, 'singleInvoicePdf'])->name('admin.invoices.pdf.single');

    // Payment detail routes
    Route::get('/admin/payment-details/{paymentId}', [InvoiceController::class, 'getPaymentDetail'])->name('admin.payment-details.show');
    Route::put('/admin/payment-details/{paymentId}', [InvoiceController::class, 'updatePaymentDetail'])->name('admin.payment-details.update');
    Route::delete('/admin/payment-details/{paymentId}', [InvoiceController::class, 'deletePaymentDetail'])->name('admin.payment-details.delete');

    // User dashboard routes
    Route::get('/user/dashboard', [UserDashboardController::class, 'index'])->name('user.dashboard');
    Route::post('/user/invoices/{id}/complete', [UserDashboardController::class, 'completeOrder'])->name('user.invoices.complete');
    Route::get('/user/advance-bill-pdf/{paymentDetailId}', [UserDashboardController::class, 'generateAdvanceBillPdf'])->name('user.advance-bill.pdf');
});

Route::get('/invoices/pdf/{filename}', function ($filename) {
    $path = storage_path('invoices/' . $filename);

    if (!file_exists($path)) {
        abort(404);
    }

    return response()->file($path);
})->name('invoices.pdf');

require __DIR__ . '/auth.php';

