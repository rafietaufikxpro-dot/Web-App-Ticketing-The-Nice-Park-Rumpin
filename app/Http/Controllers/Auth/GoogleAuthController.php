<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Exception;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use Laravel\Socialite\Facades\Socialite;

class GoogleAuthController extends Controller
{
    /**
     * Arahkan pengguna ke halaman autentikasi Google OAuth.
     */
    public function redirect(): RedirectResponse
    {
        if (empty(config('services.google.client_id')) || empty(config('services.google.client_secret'))) {
            return redirect()
                ->route('login')
                ->with('error', 'Login dengan Google belum dikonfigurasi. Mohon isi GOOGLE_CLIENT_ID dan GOOGLE_CLIENT_SECRET di file .env.');
        }

        return Socialite::driver('google')->redirect();
    }

    /**
     * Tangani callback dari Google OAuth setelah pengguna menyetujui login.
     */
    public function callback(): RedirectResponse
    {
        try {
            $googleUser = Socialite::driver('google')->user();
        } catch (Exception $e) {
            return redirect()
                ->route('login')
                ->with('error', 'Gagal masuk menggunakan akun Google. Silakan coba kembali.');
        }

        $user = User::where('google_id', $googleUser->getId())
            ->orWhere('email', $googleUser->getEmail())
            ->first();

        if ($user) {
            $user->update([
                'google_id' => $googleUser->getId(),
                'avatar' => $googleUser->getAvatar(),
                'email_verified_at' => $user->email_verified_at ?? now(),
            ]);
        } else {
            $user = User::create([
                'name' => $googleUser->getName() ?: 'Pengunjung Google',
                'email' => $googleUser->getEmail(),
                'google_id' => $googleUser->getId(),
                'avatar' => $googleUser->getAvatar(),
                'role' => 'customer',
                'password' => Hash::make(Str::random(24)),
                'email_verified_at' => now(),
            ]);
        }

        if ($user->is_active === false) {
            return redirect()
                ->route('login')
                ->with('error', 'Akun Anda sedang dinonaktifkan oleh Administrator.');
        }

        Auth::login($user, true);
        request()->session()->regenerate();
        session()->forget('url.intended');

        return redirect($user->defaultHomeRoute())
            ->with('success', 'Berhasil masuk dengan akun Google sebagai '.$user->name.'.');
    }
}
