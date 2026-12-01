<?php

namespace Tests\Feature;

use App\Mail\VisitDayReminderMail;
use App\Models\Discount;
use App\Models\ETicket;
use App\Models\Order;
use App\Models\Product;
use App\Models\SchoolSubmission;
use App\Models\User;
use Carbon\Carbon;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class AdditionalFeaturesTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(DatabaseSeeder::class);
    }

    public function test_customer_can_cancel_own_unpaid_order_but_cannot_cancel_others_or_paid_order(): void
    {
        $budi = User::where('email', 'budi@nicepark.test')->firstOrFail();
        $siti = User::where('email', 'siti@nicepark.test')->firstOrFail();
        $product = Product::where('type', 'general_ticket')->firstOrFail();

        $order = Order::create([
            'order_code' => 'NPR-GEN-CANCEL01',
            'user_id' => $budi->id,
            'product_id' => $product->id,
            'order_type' => 'general_ticket',
            'visit_date' => now()->addDays(2)->format('Y-m-d'),
            'quantity' => 2,
            'unit_price' => $product->price,
            'total_amount' => $product->price * 2,
            'status' => 'pending_payment',
        ]);

        // Pelanggan lain (Siti) tidak boleh membatalkan pesanan Budi -> 403
        $this->actingAs($siti)
            ->post(route('orders.cancel', $order))
            ->assertForbidden();

        // Pemilik pesanan (Budi) boleh membatalkan
        $this->actingAs($budi)
            ->post(route('orders.cancel', $order))
            ->assertRedirect(route('orders.show', $order))
            ->assertSessionHas('success');

        $this->assertEquals('cancelled', $order->fresh()->status);

        // Pesanan yang sudah paid tidak boleh dibatalkan
        $paidOrder = Order::create([
            'order_code' => 'NPR-GEN-PAID01',
            'user_id' => $budi->id,
            'product_id' => $product->id,
            'order_type' => 'general_ticket',
            'visit_date' => now()->addDays(2)->format('Y-m-d'),
            'quantity' => 1,
            'unit_price' => $product->price,
            'total_amount' => $product->price,
            'status' => 'paid',
        ]);

        $this->actingAs($budi)
            ->post(route('orders.cancel', $paidOrder))
            ->assertRedirect(route('orders.show', $paidOrder))
            ->assertSessionHas('error');

        $this->assertEquals('paid', $paidOrder->fresh()->status);
    }

    public function test_admin_can_verify_and_check_in_valid_eticket_and_prevents_double_check_in(): void
    {
        $admin = User::where('email', 'admin@nicepark.test')->firstOrFail();
        $budi = User::where('email', 'budi@nicepark.test')->firstOrFail();
        $product = Product::where('type', 'general_ticket')->firstOrFail();

        $order = Order::create([
            'order_code' => 'NPR-GEN-CHECKIN01',
            'user_id' => $budi->id,
            'product_id' => $product->id,
            'order_type' => 'general_ticket',
            'visit_date' => now()->format('Y-m-d'),
            'quantity' => 3,
            'unit_price' => $product->price,
            'total_amount' => $product->price * 3,
            'status' => 'paid',
        ]);

        $ticket = ETicket::create([
            'order_id' => $order->id,
            'ticket_code' => 'ETIX-NPR-TEST-0001',
            'qr_payload' => '{"ticket_code":"ETIX-NPR-TEST-0001"}',
            'issued_at' => now(),
            'status' => 'valid',
        ]);

        // Customer biasa diblokir 403
        $this->actingAs($budi)->get(route('admin.tickets.verify'))->assertForbidden();
        $this->actingAs($budi)->post(route('admin.tickets.check-in', $ticket))->assertForbidden();

        // Admin mencari tiket
        $this->actingAs($admin)
            ->get(route('admin.tickets.verify', ['code' => $ticket->ticket_code]))
            ->assertOk()
            ->assertSee($ticket->ticket_code);

        // Admin melakukan Check-In pertama -> sukses (status berubah jadi used)
        $this->actingAs($admin)
            ->post(route('admin.tickets.check-in', $ticket))
            ->assertRedirect(route('admin.tickets.verify', ['code' => $ticket->ticket_code]))
            ->assertSessionHas('success');

        $this->assertEquals('used', $ticket->fresh()->status);

        // Check-In kedua kali ditolak (anti duplikasi)
        $this->actingAs($admin)
            ->post(route('admin.tickets.check-in', $ticket))
            ->assertRedirect(route('admin.tickets.verify', ['code' => $ticket->ticket_code]))
            ->assertSessionHas('error');
    }

    public function test_admin_can_view_sales_report_and_export_pdf_and_csv(): void
    {
        $admin = User::where('email', 'admin@nicepark.test')->firstOrFail();
        $budi = User::where('email', 'budi@nicepark.test')->firstOrFail();
        $product = Product::where('type', 'general_ticket')->firstOrFail();

        Order::create([
            'order_code' => 'NPR-GEN-REPORT01',
            'user_id' => $budi->id,
            'product_id' => $product->id,
            'order_type' => 'general_ticket',
            'visit_date' => now()->addDay()->format('Y-m-d'),
            'quantity' => 5,
            'unit_price' => 30000,
            'total_amount' => 150000,
            'status' => 'paid',
        ]);

        // Customer diblokir 403
        $this->actingAs($budi)->get(route('admin.reports.index'))->assertForbidden();

        // Admin melihat halaman laporan
        $this->actingAs($admin)
            ->get(route('admin.reports.index'))
            ->assertOk()
            ->assertSee('NPR-GEN-REPORT01');

        // Admin export CSV
        $this->actingAs($admin)
            ->get(route('admin.reports.export-csv'))
            ->assertOk()
            ->assertHeader('content-type', 'text/csv; charset=UTF-8');

        // Admin export PDF
        $this->actingAs($admin)
            ->get(route('admin.reports.export-pdf'))
            ->assertOk()
            ->assertHeader('content-type', 'application/pdf');
    }

    public function test_admin_cannot_create_customer_orders_and_gets_403(): void
    {
        $admin = User::where('email', 'admin@nicepark.test')->firstOrFail();
        $generalProduct = Product::where('type', 'general_ticket')->firstOrFail();
        $schoolProduct = Product::where('type', 'school_package')->firstOrFail();

        $this->actingAs($admin)->get(route('orders.create-general', $generalProduct))->assertForbidden();
        $this->actingAs($admin)->get(route('orders.create-school', $schoolProduct))->assertForbidden();
    }

    public function test_weekday_ticket_rejects_weekend_date_and_school_package_requires_h_minus_3(): void
    {
        $budi = User::where('email', 'budi@nicepark.test')->firstOrFail();
        $weekdayProduct = Product::where('name', 'like', '%Weekday%')->firstOrFail();
        $schoolProduct = Product::where('type', 'school_package')->firstOrFail();

        // Tiket Weekday menolak hari Minggu
        $nextSunday = now()->next(Carbon::SUNDAY)->format('Y-m-d');
        $this->actingAs($budi)
            ->post(route('orders.store-general', $weekdayProduct), [
                'visit_date' => $nextSunday,
                'quantity' => 2,
            ])
            ->assertSessionHasErrors('visit_date');

        // Paket Sekolah menolak kunjungan kurang dari H-3 (misal besok)
        $this->actingAs($budi)
            ->post(route('orders.store-school', $schoolProduct), [
                'school_name' => 'SDN 01 Rumpin',
                'pic_name' => 'Budi',
                'pic_phone' => '081211112222',
                'visit_date' => now()->addDay()->format('Y-m-d'),
                'quantity' => 30,
            ])
            ->assertSessionHasErrors('visit_date');
    }

    public function test_midtrans_webhook_rejects_mismatched_gross_amount(): void
    {
        config(['midtrans.server_key' => 'SB-Mid-server-test-secret-key']);

        $budi = User::where('email', 'budi@nicepark.test')->firstOrFail();
        $product = Product::where('type', 'general_ticket')->firstOrFail();

        $order = Order::create([
            'order_code' => 'NPR-GEN-MISMATCH01',
            'user_id' => $budi->id,
            'product_id' => $product->id,
            'order_type' => 'general_ticket',
            'visit_date' => now()->addDays(2)->format('Y-m-d'),
            'quantity' => 2,
            'unit_price' => 30000,
            'total_amount' => 60000,
            'status' => 'pending_payment',
        ]);

        $statusCode = '200';
        $wrongAmount = '10000.00';
        $validSignature = hash('sha512', $order->order_code.$statusCode.$wrongAmount.config('midtrans.server_key'));

        $this->postJson(route('payments.notification'), [
            'order_id' => $order->order_code,
            'status_code' => $statusCode,
            'gross_amount' => $wrongAmount,
            'transaction_status' => 'settlement',
            'signature_key' => $validSignature,
        ])->assertStatus(422);

        $this->assertEquals('pending_payment', $order->fresh()->status);
    }

    public function test_admin_cannot_check_in_expired_visit_date_eticket(): void
    {
        $admin = User::where('email', 'admin@nicepark.test')->firstOrFail();
        $budi = User::where('email', 'budi@nicepark.test')->firstOrFail();
        $product = Product::where('type', 'general_ticket')->firstOrFail();

        $order = Order::create([
            'order_code' => 'NPR-GEN-PAST01',
            'user_id' => $budi->id,
            'product_id' => $product->id,
            'order_type' => 'general_ticket',
            'visit_date' => now()->subDays(2)->format('Y-m-d'),
            'quantity' => 2,
            'unit_price' => $product->price,
            'total_amount' => $product->price * 2,
            'status' => 'paid',
        ]);

        $ticket = ETicket::create([
            'order_id' => $order->id,
            'ticket_code' => 'ETIX-NPR-PAST-0001',
            'qr_payload' => '{"ticket_code":"ETIX-NPR-PAST-0001"}',
            'issued_at' => now()->subDays(3),
            'status' => 'valid',
        ]);

        $this->actingAs($admin)
            ->post(route('admin.tickets.check-in', $ticket))
            ->assertRedirect(route('admin.tickets.verify', ['code' => $ticket->ticket_code]))
            ->assertSessionHas('error');

        $this->assertEquals('valid', $ticket->fresh()->status);
    }

    public function test_admin_can_upload_and_update_product_image(): void
    {
        Storage::fake('public');

        $admin = User::where('email', 'admin@nicepark.test')->firstOrFail();
        $file = UploadedFile::fake()->image('poster-baru.jpg', 400, 500);

        $this->actingAs($admin)
            ->post(route('admin.products.store'), [
                'name' => 'Paket Cooking Class Anak',
                'type' => 'general_ticket',
                'price' => 55000,
                'min_participants' => 1,
                'description' => 'Aktivitas memasak seru untuk anak.',
                'terms' => 'Berlaku setiap hari.',
                'is_active' => true,
                'image' => $file,
            ])
            ->assertRedirect(route('admin.products.index'));

        $product = Product::where('name', 'Paket Cooking Class Anak')->firstOrFail();
        $this->assertNotNull($product->image);
        Storage::disk('public')->assertExists($product->image);
    }

    public function test_expired_visit_date_order_cannot_be_paid_and_admin_cannot_delete_own_account(): void
    {
        $budi = User::where('email', 'budi@nicepark.test')->firstOrFail();
        $admin = User::where('email', 'admin@nicepark.test')->firstOrFail();
        $product = Product::where('type', 'general_ticket')->firstOrFail();

        $pastOrder = Order::create([
            'order_code' => 'NPR-GEN-PASTPAY01',
            'user_id' => $budi->id,
            'product_id' => $product->id,
            'order_type' => 'general_ticket',
            'visit_date' => now()->subDay()->format('Y-m-d'),
            'quantity' => 1,
            'unit_price' => $product->price,
            'total_amount' => $product->price,
            'status' => 'pending_payment',
        ]);

        $this->assertFalse($pastOrder->canBePaid());
        $this->actingAs($budi)
            ->get(route('orders.pay', $pastOrder))
            ->assertRedirect(route('orders.show', $pastOrder))
            ->assertSessionHas('error');

        // Admin tidak boleh menghapus akunnya sendiri
        $this->actingAs($admin)
            ->delete(route('profile.destroy'), ['password' => 'password'])
            ->assertRedirect(route('profile.edit'))
            ->assertSessionHas('error');

        $this->assertDatabaseHas('users', ['id' => $admin->id]);
    }

    public function test_staff_roles_have_strict_access_boundaries_and_record_checkin_and_activity_logs(): void
    {
        $admin = User::where('email', 'admin@nicepark.test')->firstOrFail();
        $loket = User::where('email', 'loket@nicepark.test')->firstOrFail();
        $marketing = User::where('email', 'marketing@nicepark.test')->firstOrFail();
        $budi = User::where('email', 'budi@nicepark.test')->firstOrFail();
        $product = Product::where('type', 'general_ticket')->firstOrFail();

        // 1. Petugas Loket boleh akses Cek Tiket, tapi DILARANG (403) akses Laporan, Produk, Pengajuan Sekolah, & Kelola Staf
        $this->actingAs($loket)->get(route('admin.tickets.verify'))->assertOk();
        $this->actingAs($loket)->get(route('admin.reports.index'))->assertForbidden();
        $this->actingAs($loket)->get(route('admin.products.index'))->assertForbidden();
        $this->actingAs($loket)->get(route('admin.school-submissions.index'))->assertForbidden();
        $this->actingAs($loket)->get(route('admin.staff.index'))->assertForbidden();

        // 2. Staf Marketing boleh akses Pengajuan Sekolah & Pesanan, tapi DILARANG (403) akses Cek Tiket, Laporan, Produk, & Kelola Staf
        $this->actingAs($marketing)->get(route('admin.school-submissions.index'))->assertOk();
        $this->actingAs($marketing)->get(route('admin.orders.index'))->assertOk();
        $this->actingAs($marketing)->get(route('admin.tickets.verify'))->assertForbidden();
        $this->actingAs($marketing)->get(route('admin.reports.index'))->assertForbidden();
        $this->actingAs($marketing)->get(route('admin.products.index'))->assertForbidden();
        $this->actingAs($marketing)->get(route('admin.staff.index'))->assertForbidden();

        // 3. Petugas Loket melakukan Check-In -> mencatat checked_in_by, checked_in_at, dan ActivityLog
        $order = Order::create([
            'order_code' => 'NPR-GEN-LOKET01',
            'user_id' => $budi->id,
            'product_id' => $product->id,
            'order_type' => 'general_ticket',
            'visit_date' => now()->format('Y-m-d'),
            'quantity' => 2,
            'unit_price' => $product->price,
            'total_amount' => $product->price * 2,
            'status' => 'paid',
        ]);

        $ticket = ETicket::create([
            'order_id' => $order->id,
            'ticket_code' => 'ETIX-NPR-LOKET-001',
            'qr_payload' => '{"ticket_code":"ETIX-NPR-LOKET-001"}',
            'issued_at' => now(),
            'status' => 'valid',
        ]);

        $this->actingAs($loket)
            ->post(route('admin.tickets.check-in', $ticket))
            ->assertRedirect(route('admin.tickets.verify', ['code' => $ticket->ticket_code]))
            ->assertSessionHas('success');

        $ticket->refresh();
        $this->assertEquals('used', $ticket->status);
        $this->assertEquals($loket->id, $ticket->checked_in_by);
        $this->assertNotNull($ticket->checked_in_at);

        $this->assertDatabaseHas('activity_logs', [
            'user_id' => $loket->id,
            'action' => 'ticket.checkin',
        ]);

        // 4. Admin dapat melihat halaman Kelola Karyawan & Log Aktivitas
        $this->actingAs($admin)->get(route('admin.staff.index'))->assertOk()->assertSee($loket->name);
        $this->actingAs($admin)->get(route('admin.activity-logs.index'))->assertOk()->assertSee('ETIX-NPR-LOKET-001');
    }

    public function test_official_prices_max_non_group_limit_and_server_side_discount_calculation(): void
    {
        $admin = User::where('email', 'admin@nicepark.test')->firstOrFail();
        $budi = User::where('email', 'budi@nicepark.test')->firstOrFail();

        $weekdayProduct = Product::where('name', 'like', '%Weekday%')->firstOrFail();
        $weekendProduct = Product::where('name', 'like', '%Weekend%')->firstOrFail();
        $schoolProduct = Product::where('type', 'school_package')->firstOrFail();

        // 1. Cek harga resmi & batas maks. non-rombongan dari seeder
        $this->assertEquals(30000.0, (float) $weekdayProduct->price);
        $this->assertEquals(35000.0, (float) $weekendProduct->price);
        $this->assertEquals(19, $weekdayProduct->max_participants);
        $this->assertEquals(19, $weekendProduct->max_participants);
        $this->assertDatabaseHas('discounts', [
            'name' => 'Promo Rombongan Sekolah',
            'percentage' => 20,
            'applicable_type' => 'school_package',
        ]);

        // 2. Tiket Umum menolak pembelian 20 tiket (melebihi batas maks. 19 untuk non-rombongan)
        $nextMonday = now()->next(Carbon::MONDAY)->format('Y-m-d');
        $this->actingAs($budi)
            ->post(route('orders.store-general', $weekdayProduct), [
                'visit_date' => $nextMonday,
                'quantity' => 20,
            ])
            ->assertSessionHasErrors('quantity');

        // 3. Tiket Umum 2 tiket (di bawah min_quantity promo 5) -> 0% diskon, total dihitung server
        $this->actingAs($budi)
            ->post(route('orders.store-general', $weekdayProduct), [
                'visit_date' => $nextMonday,
                'quantity' => 2,
            ])
            ->assertRedirect();

        $generalOrderSmall = Order::where('user_id', $budi->id)
            ->where('product_id', $weekdayProduct->id)
            ->latest('id')
            ->firstOrFail();

        $this->assertEquals(60000.0, (float) $generalOrderSmall->subtotal_amount);
        $this->assertEquals(0.0, (float) $generalOrderSmall->discount_amount);
        $this->assertEquals(60000.0, (float) $generalOrderSmall->total_amount);

        // 3b. Tiket Umum 19 tiket (memenuhi Promo Liburan Keluarga 10% min 5 tiket)
        $this->actingAs($budi)
            ->post(route('orders.store-general', $weekdayProduct), [
                'visit_date' => $nextMonday,
                'quantity' => 19,
            ])
            ->assertRedirect();

        $generalOrder = Order::where('user_id', $budi->id)
            ->where('product_id', $weekdayProduct->id)
            ->latest('id')
            ->firstOrFail();

        $this->assertEquals(570000.0, (float) $generalOrder->subtotal_amount);
        $this->assertEquals(10.0, (float) $generalOrder->discount_percentage);
        $this->assertEquals('Promo Liburan Keluarga', $generalOrder->discount_name);
        $this->assertEquals(57000.0, (float) $generalOrder->discount_amount);
        $this->assertEquals(513000.0, (float) $generalOrder->total_amount);

        // 4. Paket Sekolah menghitung diskon 20% murni di server (mengabaikan manipulasi input client)
        $this->actingAs($budi)
            ->post(route('orders.store-school', $schoolProduct), [
                'school_name' => 'SDN 02 Rumpin',
                'pic_name' => 'Ibu Rina',
                'pic_phone' => '081299998888',
                'visit_date' => now()->addDays(7)->format('Y-m-d'),
                'quantity' => 25,
                'discount_percentage' => 90,
                'total_amount' => 1000,
            ])
            ->assertRedirect();

        $schoolOrder = Order::where('user_id', $budi->id)
            ->where('product_id', $schoolProduct->id)
            ->latest('id')
            ->firstOrFail();

        $expectedSubtotal = (float) $schoolProduct->price * 25;
        $expectedDiscount = round($expectedSubtotal * 0.20, 2);
        $expectedTotal = $expectedSubtotal - $expectedDiscount;

        $this->assertEquals($expectedSubtotal, (float) $schoolOrder->subtotal_amount);
        $this->assertEquals(20.0, (float) $schoolOrder->discount_percentage);
        $this->assertEquals('Promo Rombongan Sekolah', $schoolOrder->discount_name);
        $this->assertEquals($expectedDiscount, (float) $schoolOrder->discount_amount);
        $this->assertEquals($expectedTotal, (float) $schoolOrder->total_amount);

        // 5. Admin dapat membuat produk dengan diskon & batas maksimal peserta
        $this->actingAs($admin)
            ->post(route('admin.products.store'), [
                'name' => 'Promo Tiket Liburan Keluarga',
                'type' => 'general_ticket',
                'price' => 40000,
                'discount_percentage' => 15,
                'min_participants' => 1,
                'max_participants' => 10,
                'description' => 'Promo khusus keluarga.',
                'terms' => 'Maksimal 10 tiket per transaksi.',
                'is_active' => true,
            ])
            ->assertRedirect(route('admin.products.index'));

        $this->assertDatabaseHas('products', [
            'name' => 'Promo Tiket Liburan Keluarga',
            'discount_percentage' => 15,
            'max_participants' => 10,
        ]);
    }

    public function test_admin_can_customize_scheduled_discounts_and_respects_time_window(): void
    {
        $admin = User::where('email', 'admin@nicepark.test')->firstOrFail();
        $budi = User::where('email', 'budi@nicepark.test')->firstOrFail();
        $loket = User::where('email', 'loket@nicepark.test')->firstOrFail();
        $weekdayProduct = Product::where('name', 'like', '%Weekday%')->firstOrFail();

        // Pelanggan & Petugas Loket diblokir 403 dari halaman Promo & Diskon
        $this->actingAs($budi)->get(route('admin.discounts.index'))->assertForbidden();
        $this->actingAs($loket)->get(route('admin.discounts.index'))->assertForbidden();

        // Validasi: ends_at harus setelah starts_at
        $this->actingAs($admin)
            ->post(route('admin.discounts.store'), [
                'name' => 'Promo Salah Waktu',
                'percentage' => 25,
                'applicable_type' => 'all',
                'min_quantity' => 1,
                'starts_at' => now()->addDays(5)->format('Y-m-d\TH:i'),
                'ends_at' => now()->addDays(2)->format('Y-m-d\TH:i'),
                'is_active' => true,
            ])
            ->assertSessionHasErrors('ends_at');

        // Admin menambahkan promo aktif 25%, promo kedaluwarsa 50%, & promo masa depan 40%
        $this->actingAs($admin)
            ->post(route('admin.discounts.store'), [
                'name' => 'Promo Merdeka Spesial',
                'percentage' => 25,
                'applicable_type' => 'general_ticket',
                'min_quantity' => 1,
                'starts_at' => now()->subHour()->format('Y-m-d\TH:i'),
                'ends_at' => now()->addDays(7)->format('Y-m-d\TH:i'),
                'description' => 'Diskon kemerdekaan 25% untuk tiket umum.',
                'is_active' => true,
            ])
            ->assertRedirect(route('admin.discounts.index'));

        Discount::create([
            'name' => 'Promo Kedaluwarsa 50%',
            'percentage' => 50,
            'applicable_type' => 'all',
            'min_quantity' => 1,
            'starts_at' => now()->subDays(10),
            'ends_at' => now()->subDay(),
            'is_active' => true,
        ]);

        Discount::create([
            'name' => 'Promo Masa Depan 40%',
            'percentage' => 40,
            'applicable_type' => 'all',
            'min_quantity' => 1,
            'starts_at' => now()->addDays(2),
            'ends_at' => now()->addDays(10),
            'is_active' => true,
        ]);

        // Saat Budi pesan 2 tiket, hanya "Promo Merdeka Spesial" (25%) yang berlaku (50% expired & 40% future diabaikan)
        $nextMonday = now()->next(Carbon::MONDAY)->format('Y-m-d');
        $this->actingAs($budi)
            ->post(route('orders.store-general', $weekdayProduct), [
                'visit_date' => $nextMonday,
                'quantity' => 2,
            ])
            ->assertRedirect();

        $order = Order::where('user_id', $budi->id)->latest('id')->firstOrFail();

        $this->assertEquals('Promo Merdeka Spesial', $order->discount_name);
        $this->assertEquals(25.0, (float) $order->discount_percentage);
        $this->assertEquals(60000.0, (float) $order->subtotal_amount);
        $this->assertEquals(15000.0, (float) $order->discount_amount);
        $this->assertEquals(45000.0, (float) $order->total_amount);

        $this->assertDatabaseHas('activity_logs', [
            'user_id' => $admin->id,
            'action' => 'discount.created',
        ]);
    }

    public function test_audit_plot_holes_are_sealed(): void
    {
        $admin = User::where('email', 'admin@nicepark.test')->firstOrFail();
        $budi = User::where('email', 'budi@nicepark.test')->firstOrFail();
        $weekendProduct = Product::where('name', 'like', '%Weekend%')->firstOrFail();
        $schoolProduct = Product::where('type', 'school_package')->firstOrFail();

        // 1. Admin TIDAK boleh menghapus akun Customer melalui endpoint /admin/staff/{id}
        $this->actingAs($admin)
            ->delete(route('admin.staff.destroy', $budi))
            ->assertNotFound();

        $this->assertDatabaseHas('users', ['id' => $budi->id]);

        // 2. Check-In E-Ticket untuk tanggal kunjungan masa depan (besok) ditolak
        $futureOrder = Order::create([
            'order_code' => 'NPR-GEN-FUTURE01',
            'user_id' => $budi->id,
            'product_id' => $weekendProduct->id,
            'order_type' => 'general_ticket',
            'visit_date' => now()->addDays(2)->format('Y-m-d'),
            'quantity' => 2,
            'unit_price' => $weekendProduct->price,
            'total_amount' => $weekendProduct->price * 2,
            'status' => 'paid',
        ]);

        $futureTicket = ETicket::create([
            'order_id' => $futureOrder->id,
            'ticket_code' => 'ETIX-NPR-FUTURE-01',
            'qr_payload' => '{"ticket_code":"ETIX-NPR-FUTURE-01"}',
            'issued_at' => now(),
            'status' => 'valid',
        ]);

        $this->actingAs($admin)
            ->post(route('admin.tickets.check-in', $futureTicket))
            ->assertRedirect(route('admin.tickets.verify', ['code' => $futureTicket->ticket_code]))
            ->assertSessionHas('error');

        $this->assertEquals('valid', $futureTicket->fresh()->status);

        // 3. Pengajuan sekolah dengan tanggal kunjungan yang sudah lewat TIDAK boleh disetujui, tapi BOLEH ditolak
        $expiredSchoolOrder = Order::create([
            'order_code' => 'NPR-SCH-EXPIRED01',
            'user_id' => $budi->id,
            'product_id' => $schoolProduct->id,
            'order_type' => 'school_package',
            'visit_date' => now()->subDays(2)->format('Y-m-d'),
            'quantity' => 30,
            'unit_price' => $schoolProduct->price,
            'total_amount' => $schoolProduct->price * 30,
            'status' => 'pending_approval',
        ]);

        $submission = SchoolSubmission::create([
            'order_id' => $expiredSchoolOrder->id,
            'school_name' => 'SDN Terlewat',
            'pic_name' => 'Pak Joko',
            'pic_phone' => '081200001111',
        ]);

        $this->actingAs($admin)
            ->post(route('admin.school-submissions.approve', $submission), ['admin_notes' => 'Disetujui'])
            ->assertRedirect(route('admin.school-submissions.show', $submission))
            ->assertSessionHas('error');

        $this->assertEquals('pending_approval', $expiredSchoolOrder->fresh()->status);

        $this->actingAs($admin)
            ->post(route('admin.school-submissions.reject', $submission), ['admin_notes' => 'Tanggal kunjungan sudah terlewat.'])
            ->assertRedirect(route('admin.school-submissions.show', $submission))
            ->assertSessionHas('success');

        $this->assertEquals('rejected', $expiredSchoolOrder->fresh()->status);

        // 4. Tiket Weekend & Hari Libur boleh dipesan pada hari kerja (untuk tanggal merah / libur nasional)
        $nextWednesday = now()->next(Carbon::WEDNESDAY)->format('Y-m-d');
        $this->actingAs($budi)
            ->post(route('orders.store-general', $weekendProduct), [
                'visit_date' => $nextWednesday,
                'quantity' => 2,
            ])
            ->assertSessionHasNoErrors()
            ->assertRedirect();

        // 5. Staf (Petugas Loket / Marketing) TIDAK boleh menghapus akunnya sendiri lewat /profile
        $loket = User::where('email', 'loket@nicepark.test')->firstOrFail();
        $this->actingAs($loket)
            ->delete(route('profile.destroy'), ['password' => 'password'])
            ->assertRedirect(route('profile.edit'))
            ->assertSessionHas('error');

        $this->assertDatabaseHas('users', ['id' => $loket->id]);

        // 6. Menghapus produk wisata mencatat log aktivitas 'product.deleted'
        $tempProduct = Product::create([
            'name' => 'Produk Sementara Audit',
            'type' => 'general_ticket',
            'price' => 25000,
            'min_participants' => 1,
            'description' => 'Produk uji coba.',
            'terms' => 'Syarat uji coba.',
            'is_active' => true,
        ]);

        $this->actingAs($admin)
            ->delete(route('admin.products.destroy', $tempProduct))
            ->assertRedirect(route('admin.products.index'))
            ->assertSessionHas('success');

        $this->assertDatabaseHas('activity_logs', [
            'user_id' => $admin->id,
            'action' => 'product.deleted',
        ]);
    }

    public function test_pos_walk_in_sales_works_for_loket_and_admin_only(): void
    {
        $admin = User::where('email', 'admin@nicepark.test')->firstOrFail();
        $loket = User::where('email', 'loket@nicepark.test')->firstOrFail();
        $marketing = User::where('email', 'marketing@nicepark.test')->firstOrFail();
        $budi = User::where('email', 'budi@nicepark.test')->firstOrFail();
        $weekdayProduct = Product::where('name', 'like', '%Weekday%')->firstOrFail();

        // 1. Hak akses Kasir Loket (POS): Customer & Staf Marketing -> 403, Petugas Loket & Admin -> 200
        $this->actingAs($budi)->get(route('admin.pos.index'))->assertForbidden();
        $this->actingAs($marketing)->get(route('admin.pos.index'))->assertForbidden();
        $this->actingAs($loket)->get(route('admin.pos.index'))->assertOk();
        $this->actingAs($admin)->get(route('admin.pos.index'))->assertOk();

        // 2. Petugas Loket memproses transaksi Walk-In 5 tiket (otomatis dapat Promo Liburan Keluarga 10%)
        $this->actingAs($loket)
            ->post(route('admin.pos.store'), [
                'product_id' => $weekdayProduct->id,
                'quantity' => 5,
                'customer_name' => 'Keluarga Pak Hendra',
                'payment_method' => 'walk_in_cash',
                'auto_checkin' => true,
            ])
            ->assertRedirect(route('admin.pos.index'))
            ->assertSessionHas('success');

        $posOrder = Order::where('sales_channel', 'walk_in')->latest('id')->firstOrFail();
        $this->assertEquals('paid', $posOrder->status);
        $this->assertEquals('Keluarga Pak Hendra', $posOrder->customer_name);
        $this->assertEquals($loket->id, $posOrder->served_by);
        $this->assertEquals(150000.0, (float) $posOrder->subtotal_amount);
        $this->assertEquals(10.0, (float) $posOrder->discount_percentage);
        $this->assertEquals(135000.0, (float) $posOrder->total_amount);
        $this->assertNotNull($posOrder->eTicket);
        $this->assertEquals('used', $posOrder->eTicket->status);

        $this->assertDatabaseHas('activity_logs', [
            'user_id' => $loket->id,
            'action' => 'pos.sale',
        ]);
    }

    public function test_visit_day_whatsapp_reminder_sends_once_for_todays_valid_tickets(): void
    {
        Http::fake([
            'https://api.fonnte.com/send' => Http::response(['status' => true], 200),
        ]);
        Mail::fake();
        config(['services.fonnte.token' => 'test-fonnte-token']);

        $admin = User::where('email', 'admin@nicepark.test')->firstOrFail();
        $budi = User::where('email', 'budi@nicepark.test')->firstOrFail();
        $product = Product::where('type', 'general_ticket')->firstOrFail();

        // Tiket valid untuk HARI INI -> wajib terkirim pengingat
        $todayOrder = Order::create([
            'order_code' => 'NPR-REM-TODAY01',
            'user_id' => $budi->id,
            'product_id' => $product->id,
            'order_type' => 'general_ticket',
            'visit_date' => today()->format('Y-m-d'),
            'quantity' => 2,
            'unit_price' => $product->price,
            'total_amount' => $product->price * 2,
            'status' => 'paid',
        ]);

        $todayTicket = ETicket::create([
            'order_id' => $todayOrder->id,
            'ticket_code' => 'ETIX-REM-TODAY-01',
            'qr_payload' => '{"ticket_code":"ETIX-REM-TODAY-01"}',
            'issued_at' => now()->subDay(),
            'status' => 'valid',
        ]);

        // Tiket valid untuk BESOK -> tidak boleh dikirim hari ini
        $tomorrowOrder = Order::create([
            'order_code' => 'NPR-REM-TMR01',
            'user_id' => $budi->id,
            'product_id' => $product->id,
            'order_type' => 'general_ticket',
            'visit_date' => today()->addDay()->format('Y-m-d'),
            'quantity' => 2,
            'unit_price' => $product->price,
            'total_amount' => $product->price * 2,
            'status' => 'paid',
        ]);

        $tomorrowTicket = ETicket::create([
            'order_id' => $tomorrowOrder->id,
            'ticket_code' => 'ETIX-REM-TMR-01',
            'qr_payload' => '{"ticket_code":"ETIX-REM-TMR-01"}',
            'issued_at' => now(),
            'status' => 'valid',
        ]);

        // Jalankan via tombol Panel Admin
        $this->actingAs($admin)
            ->post(route('admin.tickets.send-reminders'))
            ->assertRedirect(route('admin.tickets.verify'))
            ->assertSessionHas('success');

        Http::assertSentCount(1);
        Mail::assertSent(VisitDayReminderMail::class, 1);
        $this->assertNotNull($todayTicket->fresh()->reminder_sent_at);
        $this->assertNull($tomorrowTicket->fresh()->reminder_sent_at);

        // Jalankan ulang -> tidak boleh mengirim duplikat untuk tiket yang sama
        $this->artisan('tickets:send-visit-reminders')->assertSuccessful();
        Http::assertSentCount(1);
        Mail::assertSent(VisitDayReminderMail::class, 1);
    }

    public function test_expired_eticket_label_walk_in_reminder_exclusion_and_auto_wa_notifications(): void
    {
        Http::fake([
            'https://api.fonnte.com/send' => Http::response(['status' => true], 200),
        ]);
        Mail::fake();
        config([
            'services.fonnte.token' => 'test-fonnte-token',
            'midtrans.server_key' => 'SB-Mid-server-test-wa-key',
        ]);

        $admin = User::where('email', 'admin@nicepark.test')->firstOrFail();
        $loket = User::where('email', 'loket@nicepark.test')->firstOrFail();
        $budi = User::where('email', 'budi@nicepark.test')->firstOrFail();
        $product = Product::where('type', 'general_ticket')->firstOrFail();
        $schoolProduct = Product::where('type', 'school_package')->firstOrFail();

        // 1. E-Ticket valid yang tanggal kunjungannya sudah lewat -> statusLabel() = 'Hangus / Kedaluwarsa'
        $pastOrder = Order::create([
            'order_code' => 'NPR-EXP-LABEL01',
            'user_id' => $budi->id,
            'product_id' => $product->id,
            'order_type' => 'general_ticket',
            'sales_channel' => 'online',
            'visit_date' => today()->subDay()->format('Y-m-d'),
            'quantity' => 1,
            'unit_price' => $product->price,
            'total_amount' => $product->price,
            'status' => 'paid',
        ]);

        $expiredTicket = ETicket::create([
            'order_id' => $pastOrder->id,
            'ticket_code' => 'ETIX-EXP-LABEL-01',
            'qr_payload' => '{"ticket_code":"ETIX-EXP-LABEL-01"}',
            'issued_at' => now()->subDays(2),
            'status' => 'valid',
        ]);

        $this->assertTrue($expiredTicket->isExpired());
        $this->assertEquals('Hangus / Kedaluwarsa', $expiredTicket->statusLabel());

        // 2. Transaksi Walk-In POS hari ini (status tiket valid) TIDAK boleh mengirim pengingat ke Petugas Loket
        $walkInOrder = Order::create([
            'order_code' => 'NPR-POS-NOREM01',
            'user_id' => $loket->id,
            'customer_name' => 'Tamu Walk-In',
            'product_id' => $product->id,
            'order_type' => 'general_ticket',
            'sales_channel' => 'walk_in',
            'visit_date' => today()->format('Y-m-d'),
            'quantity' => 2,
            'unit_price' => $product->price,
            'total_amount' => $product->price * 2,
            'status' => 'paid',
            'served_by' => $loket->id,
        ]);

        $walkInTicket = ETicket::create([
            'order_id' => $walkInOrder->id,
            'ticket_code' => 'ETIX-POS-NOREM-01',
            'qr_payload' => '{"ticket_code":"ETIX-POS-NOREM-01"}',
            'issued_at' => now(),
            'status' => 'valid',
        ]);

        $this->artisan('tickets:send-visit-reminders')->assertSuccessful();
        Http::assertSentCount(0);
        Mail::assertNothingSent();
        $this->assertNull($walkInTicket->fresh()->reminder_sent_at);

        // 3. Approval pengajuan sekolah otomatis mengirim WA ke PIC sekolah
        $schoolOrder = Order::create([
            'order_code' => 'NPR-SCH-WA01',
            'user_id' => $budi->id,
            'product_id' => $schoolProduct->id,
            'order_type' => 'school_package',
            'sales_channel' => 'online',
            'visit_date' => today()->addDays(5)->format('Y-m-d'),
            'quantity' => 25,
            'unit_price' => $schoolProduct->price,
            'total_amount' => $schoolProduct->price * 25,
            'status' => 'pending_approval',
        ]);

        $submission = SchoolSubmission::create([
            'order_id' => $schoolOrder->id,
            'school_name' => 'SDN 05 Rumpin',
            'pic_name' => 'Ibu Sari',
            'pic_phone' => '081277776666',
        ]);

        $this->actingAs($admin)
            ->post(route('admin.school-submissions.approve', $submission), ['admin_notes' => 'Jadwal tersedia.'])
            ->assertRedirect();

        Http::assertSentCount(1);

        // 4. Pembayaran Midtrans lunas mengirim WA E-Ticket 1x saja (idempoten jika webhook dipanggil 2x)
        $statusCode = '200';
        $grossAmount = number_format((float) $schoolOrder->total_amount, 2, '.', '');
        $signature = hash('sha512', $schoolOrder->order_code.$statusCode.$grossAmount.config('midtrans.server_key'));

        $payload = [
            'order_id' => $schoolOrder->order_code,
            'status_code' => $statusCode,
            'gross_amount' => $grossAmount,
            'transaction_status' => 'settlement',
            'payment_type' => 'qris',
            'signature_key' => $signature,
        ];

        $this->postJson(route('payments.notification'), $payload)->assertOk();
        Http::assertSentCount(2);

        // Webhook kedua kali (duplikat) tidak boleh mengirim WA ulang
        $this->postJson(route('payments.notification'), $payload)->assertOk();
        Http::assertSentCount(2);
    }

    public function test_school_schedule_and_pos_thermal_receipt_access_and_rendering(): void
    {
        $admin = User::where('email', 'admin@nicepark.test')->firstOrFail();
        $marketing = User::where('email', 'marketing@nicepark.test')->firstOrFail();
        $loket = User::where('email', 'loket@nicepark.test')->firstOrFail();
        $budi = User::where('email', 'budi@nicepark.test')->firstOrFail();
        $product = Product::where('type', 'general_ticket')->firstOrFail();
        $schoolProduct = Product::where('type', 'school_package')->firstOrFail();

        // 1. Jadwal Sekolah hanya untuk Admin & Staf Marketing (Petugas Loket & Customer -> 403)
        $this->actingAs($budi)->get(route('admin.school-schedule.index'))->assertForbidden();
        $this->actingAs($loket)->get(route('admin.school-schedule.index'))->assertForbidden();

        $schoolOrder = Order::create([
            'order_code' => 'NPR-SCH-SCHED01',
            'user_id' => $budi->id,
            'product_id' => $schoolProduct->id,
            'order_type' => 'school_package',
            'sales_channel' => 'online',
            'visit_date' => today()->addDays(2)->format('Y-m-d'),
            'quantity' => 40,
            'unit_price' => $schoolProduct->price,
            'total_amount' => $schoolProduct->price * 40,
            'status' => 'paid',
        ]);

        SchoolSubmission::create([
            'order_id' => $schoolOrder->id,
            'school_name' => 'SMPN 1 Rumpin',
            'pic_name' => 'Pak Ahmad',
            'pic_phone' => '081288889999',
        ]);

        $this->actingAs($marketing)
            ->get(route('admin.school-schedule.index', ['range' => 'week']))
            ->assertOk()
            ->assertSee('SMPN 1 Rumpin')
            ->assertSee('40 Siswa');

        // 2. Struk Thermal POS hanya untuk transaksi Walk-In & hanya bisa diakses Admin / Petugas Loket
        $posOrder = Order::create([
            'order_code' => 'NPR-POS-RCPT01',
            'user_id' => $loket->id,
            'customer_name' => 'Ibu Dewi Walk-In',
            'product_id' => $product->id,
            'order_type' => 'general_ticket',
            'sales_channel' => 'walk_in',
            'visit_date' => today()->format('Y-m-d'),
            'quantity' => 3,
            'unit_price' => $product->price,
            'subtotal_amount' => $product->price * 3,
            'total_amount' => $product->price * 3,
            'status' => 'paid',
            'served_by' => $loket->id,
        ]);

        ETicket::create([
            'order_id' => $posOrder->id,
            'ticket_code' => 'ETIX-POS-RCPT-01',
            'qr_payload' => '{"ticket_code":"ETIX-POS-RCPT-01"}',
            'issued_at' => now(),
            'status' => 'used',
        ]);

        $this->actingAs($budi)->get(route('admin.pos.receipt', $posOrder))->assertForbidden();
        $this->actingAs($marketing)->get(route('admin.pos.receipt', $posOrder))->assertForbidden();
        $this->actingAs($loket)
            ->get(route('admin.pos.receipt', $posOrder))
            ->assertOk()
            ->assertSee('NPR-POS-RCPT01')
            ->assertSee('Ibu Dewi Walk-In')
            ->assertSee('ETIX-POS-RCPT-01');

        // Order online biasa tidak boleh membuka struk thermal POS -> 404
        $this->actingAs($admin)->get(route('admin.pos.receipt', $schoolOrder))->assertNotFound();
    }
}
