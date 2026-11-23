<?php

namespace Tests\Feature;

use App\Models\ETicket;
use App\Models\Order;
use App\Models\Product;
use App\Models\User;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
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
            'visit_date' => now()->addDay()->format('Y-m-d'),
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
        $nextSunday = now()->next(\Carbon\Carbon::SUNDAY)->format('Y-m-d');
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
        $validSignature = hash('sha512', $order->order_code . $statusCode . $wrongAmount . config('midtrans.server_key'));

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
        \Illuminate\Support\Facades\Storage::fake('public');

        $admin = User::where('email', 'admin@nicepark.test')->firstOrFail();
        $file = \Illuminate\Http\UploadedFile::fake()->image('poster-baru.jpg', 400, 500);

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
        \Illuminate\Support\Facades\Storage::disk('public')->assertExists($product->image);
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
}
