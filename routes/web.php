<?php

use App\Http\Controllers\Admin\DashboardController as AdminDashboardController;
use App\Http\Controllers\Admin\OrderController as AdminOrderController;
use App\Http\Controllers\Admin\ProductController as AdminProductController;
use App\Http\Controllers\Admin\ReportController as AdminReportController;
use App\Http\Controllers\Admin\SchoolSubmissionController as AdminSchoolSubmissionController;
use App\Http\Controllers\Admin\TicketVerificationController as AdminTicketVerificationController;
use App\Http\Controllers\Auth\GoogleAuthController;
use App\Http\Controllers\CatalogController;
use App\Http\Controllers\Customer\OrderController as CustomerOrderController;
use App\Http\Controllers\Customer\PaymentController as CustomerPaymentController;
use App\Http\Controllers\ETicketController;
use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;

// 1. Halaman Publik: Katalog Wisata
Route::get('/', [CatalogController::class, 'index'])->name('catalog.index');
Route::get('/products/{product}', [CatalogController::class, 'show'])->name('catalog.show');

// 1b. Login & Daftar dengan Google OAuth (Laravel Socialite)
Route::middleware('guest')->group(function () {
    Route::get('/auth/google/redirect', [GoogleAuthController::class, 'redirect'])->name('auth.google.redirect');
    Route::get('/auth/google/callback', [GoogleAuthController::class, 'callback'])->name('auth.google.callback');
});

// 2. Endpoint Webhook Midtrans (Dikecualikan dari CSRF di bootstrap/app.php)
Route::post('/payments/midtrans-notification', [CustomerPaymentController::class, 'notification'])
    ->name('payments.notification');

// 3. Pengalihan Dashboard sesuai Peran (Role)
Route::get('/dashboard', function () {
    if (auth()->user()?->isAdmin()) {
        return redirect()->route('admin.dashboard');
    }

    return redirect()->route('orders.index');
})->middleware(['auth'])->name('dashboard');

// 4. Route Pelanggan Terautentikasi (Customer & Admin)
Route::middleware('auth')->group(function () {
    // Profil Pengguna
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    // Pemesanan Tiket Umum & Pengajuan Paket Sekolah (Khusus Pelanggan / Customer)
    Route::middleware('customer')->group(function () {
        Route::get('/products/{product}/order-general', [CustomerOrderController::class, 'createGeneral'])
            ->name('orders.create-general');
        Route::post('/products/{product}/order-general', [CustomerOrderController::class, 'storeGeneral'])
            ->name('orders.store-general');

        Route::get('/products/{product}/order-school', [CustomerOrderController::class, 'createSchool'])
            ->name('orders.create-school');
        Route::post('/products/{product}/order-school', [CustomerOrderController::class, 'storeSchool'])
            ->name('orders.store-school');
    });

    // Riwayat & Detail Pesanan (Dilindungi OrderPolicy)
    Route::get('/orders', [CustomerOrderController::class, 'index'])->name('orders.index');
    Route::get('/orders/{order}', [CustomerOrderController::class, 'show'])->name('orders.show');
    Route::post('/orders/{order}/cancel', [CustomerOrderController::class, 'cancel'])->name('orders.cancel');

    // Pembayaran Online Midtrans & Verifikasi Server-Side (Dilindungi OrderPolicy)
    Route::get('/orders/{order}/pay', [CustomerPaymentController::class, 'pay'])->name('orders.pay');
    Route::post('/orders/{order}/check-payment', [CustomerPaymentController::class, 'checkStatus'])
        ->name('orders.check-payment');

    // E-Ticket & Unduh PDF (Dilindungi OrderPolicy)
    Route::get('/orders/{order}/e-ticket', [ETicketController::class, 'show'])->name('etickets.show');
    Route::get('/orders/{order}/e-ticket/pdf', [ETicketController::class, 'downloadPdf'])->name('etickets.pdf');
});

// 5. Route Panel Admin (Dilindungi Middleware 'auth' dan 'admin')
Route::middleware(['auth', 'admin'])
    ->prefix('admin')
    ->name('admin.')
    ->group(function () {
        Route::get('/dashboard', [AdminDashboardController::class, 'index'])->name('dashboard');

        // CRUD Produk Wisata
        Route::resource('products', AdminProductController::class)->except(['show']);

        // Peninjauan & Persetujuan Pengajuan Paket Sekolah
        Route::get('/school-submissions', [AdminSchoolSubmissionController::class, 'index'])
            ->name('school-submissions.index');
        Route::get('/school-submissions/{schoolSubmission}', [AdminSchoolSubmissionController::class, 'show'])
            ->name('school-submissions.show');
        Route::post('/school-submissions/{schoolSubmission}/approve', [AdminSchoolSubmissionController::class, 'approve'])
            ->name('school-submissions.approve');
        Route::post('/school-submissions/{schoolSubmission}/reject', [AdminSchoolSubmissionController::class, 'reject'])
            ->name('school-submissions.reject');

        // Monitoring Seluruh Pesanan & Pembayaran
        Route::get('/orders', [AdminOrderController::class, 'index'])->name('orders.index');
        Route::get('/orders/{order}', [AdminOrderController::class, 'show'])->name('orders.show');

        // Verifikasi & Check-In E-Ticket di Loket Masuk
        Route::get('/tickets/verify', [AdminTicketVerificationController::class, 'index'])->name('tickets.verify');
        Route::post('/tickets/{eTicket}/check-in', [AdminTicketVerificationController::class, 'checkIn'])->name('tickets.check-in');

        // Laporan Penjualan & Export PDF / CSV
        Route::get('/reports', [AdminReportController::class, 'index'])->name('reports.index');
        Route::get('/reports/export-pdf', [AdminReportController::class, 'exportPdf'])->name('reports.export-pdf');
        Route::get('/reports/export-csv', [AdminReportController::class, 'exportCsv'])->name('reports.export-csv');
    });

require __DIR__.'/auth.php';
