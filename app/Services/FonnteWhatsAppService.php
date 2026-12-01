<?php

namespace App\Services;

use Exception;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class FonnteWhatsAppService
{
    /**
     * Kirim pesan WhatsApp melalui Fonnte API (atau catat ke log jika token belum diisi).
     */
    public function send(string $rawPhone, string $message): bool
    {
        $normalizedPhone = $this->normalizePhone($rawPhone);

        if ($normalizedPhone === '') {
            return false;
        }

        $token = (string) config('services.fonnte.token');

        if ($token === '') {
            Log::info("WhatsApp Simulasi Lokal ke {$normalizedPhone}:\n{$message}");

            return true;
        }

        try {
            $response = Http::withHeaders([
                'Authorization' => $token,
            ])->asForm()->post((string) config('services.fonnte.url', 'https://api.fonnte.com/send'), [
                'target' => $normalizedPhone,
                'message' => $message,
                'countryCode' => '62',
            ]);

            $json = $response->json();

            if (! $response->successful() || (isset($json['status']) && $json['status'] === false)) {
                Log::warning('Fonnte gagal mengirim pesan ke '.$normalizedPhone.': '.($json['reason'] ?? 'Unknown error'));

                return false;
            }

            return true;
        } catch (Exception $e) {
            Log::warning('Fonnte Exception ke '.$normalizedPhone.': '.$e->getMessage());

            return false;
        }
    }

    public function normalizePhone(string $rawPhone): string
    {
        $digits = preg_replace('/\D+/', '', $rawPhone) ?: '';

        if ($digits === '') {
            return '';
        }

        if (str_starts_with($digits, '0')) {
            return '62'.substr($digits, 1);
        }

        if (str_starts_with($digits, '8')) {
            return '62'.$digits;
        }

        return $digits;
    }
}
