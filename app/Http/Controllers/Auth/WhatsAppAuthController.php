<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\WhatsappOtp;
use Exception;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;
use Illuminate\View\View;

class WhatsAppAuthController extends Controller
{
    /**
     * Form input nomor WhatsApp untuk meminta kode OTP.
     */
    public function showPhoneForm(): View
    {
        return view('auth.whatsapp-phone');
    }

    /**
     * Buat kode OTP 6 digit & kirim ke WhatsApp melalui Fonnte API (atau Mode Simulasi Lokal jika token kosong).
     */
    public function sendOtp(Request $request): RedirectResponse
    {
        $request->validate([
            'phone' => ['required', 'string', 'regex:/^[0-9+\-\s]{9,20}$/'],
            'name' => ['nullable', 'string', 'max:255'],
        ], [
            'phone.required' => 'Nomor WhatsApp wajib diisi.',
            'phone.regex' => 'Format nomor WhatsApp tidak valid (contoh: 081234567890).',
        ]);

        $normalizedPhone = $this->normalizePhone($request->input('phone'));
        $otpCode = (string) random_int(100000, 999999);

        WhatsappOtp::where('phone', $normalizedPhone)->delete();

        WhatsappOtp::create([
            'phone' => $normalizedPhone,
            'otp_hash' => Hash::make($otpCode),
            'expires_at' => now()->addMinutes(5),
            'attempts' => 0,
        ]);

        session([
            'wa_auth_phone' => $normalizedPhone,
            'wa_auth_name' => trim((string) $request->input('name')),
        ]);

        $fonnteToken = (string) config('services.fonnte.token');
        $message = "*Wisata The Nice Park Rumpin*\n\nKode OTP Login Anda adalah: *{$otpCode}*\nBerlaku selama 5 menit. Jangan berikan kode ini kepada siapa pun.";

        if ($fonnteToken !== '') {
            try {
                $response = Http::withHeaders([
                    'Authorization' => $fonnteToken,
                ])->asForm()->post((string) config('services.fonnte.url', 'https://api.fonnte.com/send'), [
                    'target' => $normalizedPhone,
                    'message' => $message,
                    'countryCode' => '62',
                ]);

                $json = $response->json();
                if (! $response->successful() || (isset($json['status']) && $json['status'] === false)) {
                    $reason = $json['reason'] ?? 'Gagal mengirim pesan melalui Fonnte.';
                    Log::warning('Fonnte OTP gagal: '.$reason);

                    if (app()->environment(['local', 'testing'])) {
                        return redirect()
                            ->route('auth.whatsapp.verify.form')
                            ->with('error', 'Gagal mengirim WA via Fonnte ('.$reason.'). Mode simulasi lokal aktif — Kode OTP Anda: '.$otpCode);
                    }

                    return redirect()
                        ->route('auth.whatsapp.phone')
                        ->with('error', 'Gagal mengirim kode OTP ke WhatsApp saat ini. Silakan coba beberapa saat lagi atau gunakan login Email/Google.');
                }

                return redirect()
                    ->route('auth.whatsapp.verify.form')
                    ->with('success', 'Kode OTP 6 digit telah dikirim ke WhatsApp '.$normalizedPhone.'.');
            } catch (Exception $e) {
                Log::warning('Fonnte Exception: '.$e->getMessage());

                if (! app()->environment(['local', 'testing'])) {
                    return redirect()
                        ->route('auth.whatsapp.phone')
                        ->with('error', 'Layanan WhatsApp OTP sedang mengalami gangguan. Silakan coba lagi nanti.');
                }
            }
        }

        // Fallback Mode Simulasi Lokal (hanya tampilkan OTP di environment local/testing)
        if (app()->environment(['local', 'testing'])) {
            Log::info("OTP WhatsApp Simulasi untuk {$normalizedPhone}: {$otpCode}");

            return redirect()
                ->route('auth.whatsapp.verify.form')
                ->with('info', 'Mode Simulasi Lokal (FONNTE_TOKEN belum diisi): Kode OTP WhatsApp Anda adalah '.$otpCode);
        }

        return redirect()
            ->route('auth.whatsapp.phone')
            ->with('error', 'Layanan login WhatsApp belum diaktifkan oleh Administrator.');
    }

    /**
     * Form input verifikasi 6 digit kode OTP WhatsApp.
     */
    public function showVerifyForm(): View|RedirectResponse
    {
        $phone = session('wa_auth_phone');

        if (! $phone) {
            return redirect()->route('auth.whatsapp.phone');
        }

        return view('auth.whatsapp-verify', compact('phone'));
    }

    /**
     * Verifikasi kode OTP 6 digit dan login/daftarkan pengguna.
     */
    public function verifyOtp(Request $request): RedirectResponse
    {
        $request->validate([
            'otp' => ['required', 'digits:6'],
        ], [
            'otp.required' => 'Kode OTP 6 digit wajib diisi.',
            'otp.digits' => 'Kode OTP harus terdiri dari 6 digit angka.',
        ]);

        $phone = (string) session('wa_auth_phone');
        if ($phone === '') {
            return redirect()
                ->route('auth.whatsapp.phone')
                ->with('error', 'Sesi verifikasi sudah berakhir. Silakan minta ulang kode OTP.');
        }

        $otpRecord = WhatsappOtp::where('phone', $phone)->latest()->first();

        if (! $otpRecord || $otpRecord->isExpired()) {
            WhatsappOtp::where('phone', $phone)->delete();

            return redirect()
                ->route('auth.whatsapp.phone')
                ->with('error', 'Kode OTP sudah kedaluwarsa (lebih dari 5 menit). Silakan minta kode OTP baru.');
        }

        if ($otpRecord->attempts >= 5) {
            $otpRecord->delete();

            return redirect()
                ->route('auth.whatsapp.phone')
                ->with('error', 'Percobaan OTP melebihi batas maksimal. Silakan minta kode OTP baru.');
        }

        if (! Hash::check($request->input('otp'), $otpRecord->otp_hash)) {
            $otpRecord->increment('attempts');

            return back()->withErrors([
                'otp' => 'Kode OTP yang Anda masukkan salah.',
            ]);
        }

        // OTP Valid -> Hapus OTP & Cari atau Buat User
        $otpRecord->delete();
        $localFormat = '0'.substr($phone, 2);

        $user = User::whereIn('phone', [$phone, $localFormat])->first();

        if (! $user) {
            $customName = (string) session('wa_auth_name');
            $user = User::create([
                'name' => $customName !== '' ? $customName : 'Pengunjung WA '.substr($phone, -4),
                'email' => 'wa.'.$phone.'@nicepark.test',
                'phone' => $localFormat,
                'role' => 'customer',
                'is_active' => true,
                'password' => Hash::make(Str::random(24)),
                'email_verified_at' => now(),
            ]);
        }

        session()->forget(['wa_auth_phone', 'wa_auth_name', 'url.intended']);

        if ($user->is_active === false) {
            return redirect()
                ->route('login')
                ->with('error', 'Akun Anda sedang dinonaktifkan oleh Administrator.');
        }

        Auth::login($user, true);
        $request->session()->regenerate();

        return redirect($user->defaultHomeRoute())
            ->with('success', 'Berhasil masuk melalui WhatsApp sebagai '.$user->name.'.');
    }

    /**
     * Normalisasi nomor telepon ke format internasional Indonesia (628...).
     */
    public function normalizePhone(string $rawPhone): string
    {
        $digits = preg_replace('/\D+/', '', $rawPhone) ?: '';

        if (str_starts_with($digits, '0')) {
            return '62'.substr($digits, 1);
        }

        if (str_starts_with($digits, '8')) {
            return '62'.$digits;
        }

        return $digits;
    }
}
