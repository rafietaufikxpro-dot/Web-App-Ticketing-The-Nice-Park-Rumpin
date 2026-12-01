<?php

use App\Http\Controllers\Admin\ActivityLogController as AdminActivityLogController;
use App\Http\Controllers\Admin\DashboardController as AdminDashboardController;
use App\Http\Controllers\Admin\DiscountController as AdminDiscountController;
use App\Http\Controllers\Admin\OrderController as AdminOrderController;
use App\Http\Controllers\Admin\PosController as AdminPosController;
use App\Http\Controllers\Admin\ProductController as AdminProductController;
use App\Http\Controllers\Admin\ReportController as AdminReportController;
use App\Http\Controllers\Admin\SchoolSubmissionController as AdminSchoolSubmissionController;
use App\Http\Controllers\Admin\StaffController as AdminStaffController;
use App\Http\Controllers\Admin\TicketVerificationController as AdminTicketVerificationController;
use App\Http\Controllers\Auth\GoogleAuthController;
use App\Http\Controllers\Auth\WhatsAppAuthController;
use App\Http\Controllers\CatalogController;
use App\Http\Controllers\Customer\OrderController as CustomerOrderController;
use App\Http\Controllers\Customer\PaymentController as CustomerPaymentController;
use App\Http\Controllers\ETicketController;
use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;

// 1. Halaman Publik: Katalog Wisata
Route::get('/', [CatalogController::class, 'index'])->name('catalog.index');
Route::get('/products/{product}', [CatalogController::class, 'show'])->name('catalog.show');

// 1b. Login & Daftar dengan Google OAuth & Nomor WhatsApp (Fonnte OTP)
Route::middleware('guest')->group(function () {
    Route::get('/auth/google/redirect', [GoogleAuthController::class, 'redirect'])->name('auth.google.redirect');
    Route::get('/auth/google/callback', [GoogleAuthController::class, 'callback'])->name('auth.google.callback');

    Route::get('/auth/whatsapp', [WhatsAppAuthController::class, 'showPhoneForm'])->name('auth.whatsapp.phone');
    Route::post('/auth/whatsapp/send-otp', [WhatsAppAuthController::class, 'sendOtp'])
        ->middleware('throttle:5,1')
        ->name('auth.whatsapp.send');
    Route::get('/auth/whatsapp/verify', [WhatsAppAuthController::class, 'showVerifyForm'])->name('auth.whatsapp.verify.form');
    Route::post('/auth/whatsapp/verify', [WhatsAppAuthController::class, 'verifyOtp'])
        ->middleware('throttle:10,1')
        ->name('auth.whatsapp.verify');
});

// 2. Endpoint Webhook Midtrans (Dikecualikan dari CSRF di bootstrap/app.php)
Route::post('/payments/midtrans-notification', [CustomerPaymentController::class, 'notification'])
    ->name('payments.notification');

// 3. Pengalihan Dashboard sesuai Peran (Role)
Route::get('/dashboard', function () {
    $user = auth()->user();

    if ($user && $user->isStaff()) {
        return redirect($user->defaultHomeRoute());
    }

    return redirect()->route('orders.index');
})->middleware(['auth'])->name('dashboard');

// 4. Route Pengguna Terautentikasi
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

// 5. Route Panel Internal (Admin, Staf Marketing, Petugas Loket)
Route::middleware(['auth', 'role:admin,staf_marketing,petugas_loket'])
    ->prefix('admin')
    ->name('admin.')
    ->group(function () {
        // A. Khusus Administrator Penuh
        Route::middleware('role:admin')->group(function () {
            Route::get('/dashboard', [AdminDashboardController::class, 'index'])->name('dashboard');
            Route::resource('products', AdminProductController::class)->except(['show']);
            Route::resource('discounts', AdminDiscountController::class)->except(['show']);

            // Laporan Penjualan & Export PDF / CSV
            Route::get('/reports', [AdminReportController::class, 'index'])->name('reports.index');
            Route::get('/reports/export-pdf', [AdminReportController::class, 'exportPdf'])->name('reports.export-pdf');
            Route::get('/reports/export-csv', [AdminReportController::class, 'exportCsv'])->name('reports.export-csv');

            // Manajemen Akun Staf & Karyawan
            Route::resource('staff', AdminStaffController::class)->except(['show']);

            // Log Aktivitas Staf (Audit Trail)
            Route::get('/activity-logs', [AdminActivityLogController::class, 'index'])->name('activity-logs.index');
        });

        // B. Admin & Staf Marketing: Peninjauan Pengajuan Sekolah, Jadwal Kunjungan & Monitoring Pesanan
        Route::middleware('role:admin,staf_marketing')->group(function () {
            Route::get('/school-schedule', [AdminSchoolSubmissionController::class, 'schedule'])
                ->name('school-schedule.index');
            Route::get('/school-submissions', [AdminSchoolSubmissionController::class, 'index'])
                ->name('school-submissions.index');
            Route::get('/school-submissions/{schoolSubmission}', [AdminSchoolSubmissionController::class, 'show'])
                ->name('school-submissions.show');
            Route::post('/school-submissions/{schoolSubmission}/approve', [AdminSchoolSubmissionController::class, 'approve'])
                ->name('school-submissions.approve');
            Route::post('/school-submissions/{schoolSubmission}/reject', [AdminSchoolSubmissionController::class, 'reject'])
                ->name('school-submissions.reject');

            Route::get('/orders', [AdminOrderController::class, 'index'])->name('orders.index');
            Route::get('/orders/{order}', [AdminOrderController::class, 'show'])->name('orders.show');
        });

        // C. Admin & Petugas Loket: Verifikasi E-Ticket & Kasir Loket (POS Walk-In)
        Route::middleware('role:admin,petugas_loket')->group(function () {
            Route::get('/tickets/verify', [AdminTicketVerificationController::class, 'index'])->name('tickets.verify');
            Route::post('/tickets/{eTicket}/check-in', [AdminTicketVerificationController::class, 'checkIn'])->name('tickets.check-in');
            Route::post('/tickets/send-reminders', [AdminTicketVerificationController::class, 'sendReminders'])->name('tickets.send-reminders');

            Route::get('/pos', [AdminPosController::class, 'index'])->name('pos.index');
            Route::post('/pos', [AdminPosController::class, 'store'])->name('pos.store');
            Route::get('/pos/{order}/receipt', [AdminPosController::class, 'receipt'])->name('pos.receipt');
        });
    });

require __DIR__.'/auth.php';
