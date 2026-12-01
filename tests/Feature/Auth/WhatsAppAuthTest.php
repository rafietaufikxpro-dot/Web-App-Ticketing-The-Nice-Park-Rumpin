<?php

namespace Tests\Feature\Auth;

use App\Models\User;
use App\Models\WhatsappOtp;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Http;
use Tests\TestCase;

class WhatsAppAuthTest extends TestCase
{
    use RefreshDatabase;

    public function test_send_otp_via_fonnte_and_verify_logs_in_existing_or_new_user(): void
    {
        config(['services.fonnte.token' => 'test-fonnte-token']);

        Http::fake([
            'api.fonnte.com/*' => Http::response(['status' => true, 'detail' => 'success'], 200),
        ]);

        // 1. Minta OTP untuk nomor baru
        $this->post(route('auth.whatsapp.send'), [
            'phone' => '081299998888',
            'name' => 'Rafi WhatsApp',
        ])->assertRedirect(route('auth.whatsapp.verify.form'));

        $this->assertDatabaseHas('whatsapp_otps', [
            'phone' => '6281299998888',
        ]);

        // Set OTP yang diketahui untuk diuji verifikasinya
        $otpRecord = WhatsappOtp::where('phone', '6281299998888')->firstOrFail();
        $otpRecord->update(['otp_hash' => Hash::make('123456')]);

        // 2. Kirim OTP salah -> gagal
        $this->post(route('auth.whatsapp.verify'), [
            'otp' => '000000',
        ])->assertSessionHasErrors('otp');

        // 3. Kirim OTP benar -> user terbuat & langsung login
        $this->post(route('auth.whatsapp.verify'), [
            'otp' => '123456',
        ])->assertRedirect(route('dashboard'));

        $this->assertAuthenticated();
        $this->assertDatabaseHas('users', [
            'name' => 'Rafi WhatsApp',
            'phone' => '081299998888',
            'role' => 'customer',
        ]);
    }
}
