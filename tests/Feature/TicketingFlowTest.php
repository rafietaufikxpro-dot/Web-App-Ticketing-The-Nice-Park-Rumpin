<?php

namespace Tests\Feature;

use App\Models\Order;
use App\Models\Product;
use App\Models\User;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class TicketingFlowTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(DatabaseSeeder::class);
    }

    public function test_guest_can_view_catalog_and_product_detail_but_redirected_when_ordering(): void
    {
        $product = Product::where('type', 'general_ticket')->firstOrFail();

        $this->get(route('catalog.index'))
            ->assertOk()
            ->assertSee($product->name);

        $this->get(route('catalog.show', $product))
            ->assertOk()
            ->assertSee($product->name);

        $this->get(route('orders.create-general', $product))
            ->assertRedirect(route('login'));
    }

    public function test_general_ticket_order_calculates_price_strictly_on_server(): void
    {
        $customer = User::where('email', 'budi@nicepark.test')->firstOrFail();
        $product = Product::where('type', 'general_ticket')->firstOrFail();

        // Kirim input unit_price & total_amount palsu dari client untuk memastikan server mengabaikannya
        $nextWeekday = now()->next(\Carbon\Carbon::WEDNESDAY)->format('Y-m-d');
        $response = $this->actingAs($customer)->post(route('orders.store-general', $product), [
            'visit_date' => $nextWeekday,
            'quantity' => 4,
            'unit_price' => 100,
            'total_amount' => 400,
        ]);

        $order = Order::firstOrFail();
        $response->assertRedirect(route('orders.show', $order));

        $expectedTotal = (float) $product->price * 4;
        $this->assertEquals('pending_payment', $order->status);
        $this->assertEquals((float) $product->price, (float) $order->unit_price);
        $this->assertEquals($expectedTotal, (float) $order->total_amount);
    }

    public function test_school_package_validates_min_participants_and_requires_admin_approval_before_payment(): void
    {
        $customer = User::where('email', 'budi@nicepark.test')->firstOrFail();
        $admin = User::where('email', 'admin@nicepark.test')->firstOrFail();
        $schoolProduct = Product::where('type', 'school_package')->firstOrFail();

        // 1. Gagal jika jumlah peserta kurang dari min_participants
        $this->actingAs($customer)->post(route('orders.store-school', $schoolProduct), [
            'school_name' => 'SDN 01 Rumpin',
            'pic_name' => 'Budi Santoso',
            'pic_phone' => '081211112222',
            'visit_date' => now()->addDays(5)->format('Y-m-d'),
            'quantity' => $schoolProduct->min_participants - 5,
        ])->assertSessionHasErrors('quantity');

        // 2. Berhasil jika memenuhi min_participants -> status: pending_approval
        $quantity = $schoolProduct->min_participants + 5;
        $this->actingAs($customer)->post(route('orders.store-school', $schoolProduct), [
            'school_name' => 'SDN 01 Rumpin',
            'pic_name' => 'Budi Santoso',
            'pic_phone' => '081211112222',
            'visit_date' => now()->addDays(5)->format('Y-m-d'),
            'quantity' => $quantity,
            'notes' => 'Mohon disiapkan pemandu edukasi.',
        ])->assertRedirect();

        $order = Order::with('schoolSubmission')->firstOrFail();
        $this->assertEquals('pending_approval', $order->status);
        $this->assertNotNull($order->schoolSubmission);
        $this->assertFalse($order->canBePaid());

        // 3. Pelanggan mencoba akses halaman bayar sebelum disetujui admin -> ditolak redirect dengan pesan error
        $this->actingAs($customer)
            ->get(route('orders.pay', $order))
            ->assertRedirect(route('orders.show', $order))
            ->assertSessionHas('error');

        // 4. Admin menyetujui pengajuan sekolah
        $this->actingAs($admin)
            ->post(route('admin.school-submissions.approve', $order->schoolSubmission), [
                'admin_notes' => 'Kuota tersedia, silakan lanjutkan pembayaran.',
            ])
            ->assertRedirect(route('admin.school-submissions.show', $order->schoolSubmission));

        $order->refresh();
        $this->assertEquals('approved', $order->status);
        $this->assertEquals($admin->id, $order->schoolSubmission->reviewed_by);
        $this->assertNotNull($order->schoolSubmission->reviewed_at);
        $this->assertTrue($order->canBePaid());
    }

    public function test_ownership_authorization_blocks_other_customer_with_403_forbidden(): void
    {
        $budi = User::where('email', 'budi@nicepark.test')->firstOrFail();
        $siti = User::where('email', 'siti@nicepark.test')->firstOrFail();
        $product = Product::where('type', 'general_ticket')->firstOrFail();

        $budiOrder = Order::create([
            'order_code' => 'NPR-GEN-TEST01',
            'user_id' => $budi->id,
            'product_id' => $product->id,
            'order_type' => 'general_ticket',
            'visit_date' => now()->addDay()->format('Y-m-d'),
            'quantity' => 2,
            'unit_price' => $product->price,
            'total_amount' => $product->price * 2,
            'status' => 'pending_payment',
        ]);

        // Siti (Pelanggan B) mencoba melihat detail pesanan, membayar, dan melihat e-ticket milik Budi (Pelanggan A)
        $this->actingAs($siti)->get(route('orders.show', $budiOrder))->assertForbidden();
        $this->actingAs($siti)->get(route('orders.pay', $budiOrder))->assertForbidden();
        $this->actingAs($siti)->get(route('etickets.show', $budiOrder))->assertForbidden();
        $this->actingAs($siti)->get(route('etickets.pdf', $budiOrder))->assertForbidden();
    }

    public function test_customer_cannot_access_admin_routes_and_gets_403_forbidden(): void
    {
        $customer = User::where('email', 'budi@nicepark.test')->firstOrFail();

        $this->actingAs($customer)->get(route('admin.dashboard'))->assertForbidden();
        $this->actingAs($customer)->get(route('admin.products.index'))->assertForbidden();
        $this->actingAs($customer)->get(route('admin.school-submissions.index'))->assertForbidden();
        $this->actingAs($customer)->get(route('admin.orders.index'))->assertForbidden();
    }

    public function test_midtrans_webhook_verifies_signature_and_issues_eticket_idempotently(): void
    {
        config(['midtrans.server_key' => 'SB-Mid-server-test-secret-key']);

        $budi = User::where('email', 'budi@nicepark.test')->firstOrFail();
        $product = Product::where('type', 'general_ticket')->firstOrFail();

        $order = Order::create([
            'order_code' => 'NPR-GEN-WEBHOOK01',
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
        $grossAmount = '60000.00';

        // 1. Signature tidak valid -> harus ditolak 403
        $this->postJson(route('payments.notification'), [
            'order_id' => $order->order_code,
            'status_code' => $statusCode,
            'gross_amount' => $grossAmount,
            'transaction_status' => 'settlement',
            'signature_key' => 'invalid-signature',
        ])->assertForbidden();

        // 2. Signature SHA-512 valid -> status menjadi paid & E-Ticket terbit otomatis
        $validSignature = hash('sha512', $order->order_code . $statusCode . $grossAmount . config('midtrans.server_key'));

        $payload = [
            'order_id' => $order->order_code,
            'status_code' => $statusCode,
            'gross_amount' => $grossAmount,
            'transaction_id' => 'MID-TRX-999',
            'payment_type' => 'bank_transfer',
            'transaction_status' => 'settlement',
            'fraud_status' => 'accept',
            'signature_key' => $validSignature,
        ];

        $this->postJson(route('payments.notification'), $payload)
            ->assertOk()
            ->assertJson([
                'order_code' => $order->order_code,
                'status' => 'paid',
                'e_ticket_issued' => true,
            ]);

        $order->refresh();
        $this->assertEquals('paid', $order->status);
        $this->assertNotNull($order->eTicket);
        $firstTicketCode = $order->eTicket->ticket_code;

        // 3. Idempotensi: jika webhook dikirim ulang oleh Midtrans, kode tiket tidak berubah & tidak duplikat
        $this->postJson(route('payments.notification'), $payload)->assertOk();
        $this->assertEquals(1, $order->eTicket()->count());
        $this->assertEquals($firstTicketCode, $order->fresh()->eTicket->ticket_code);
    }
}
