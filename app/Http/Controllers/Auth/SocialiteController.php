<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Laravel\Socialite\Facades\Socialite;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class SocialiteController extends Controller
{
    // Mengarahkan user ke halaman otentikasi provider
    public function redirect($provider)
    {
        return Socialite::driver($provider)->redirect();
    }

    // Menangani data yang dikirim kembali oleh provider
    public function callback($provider)
    {
        try {
            $socialUser = Socialite::driver($provider)->user();

            // Cari user berdasarkan email. Jika tidak ada, provider_id akan digunakan.
            $user = User::updateOrCreate([
                'email' => $socialUser->getEmail(),
            ], [
                'provider' => $provider,
                'provider_id' => $socialUser->getId(),
                'name' => $socialUser->getName(),
                'provider_token' => $socialUser->token,
                'password' => Hash::make(Str::random(16)) // Buat password acak
            ]);

            Auth::login($user);

            return redirect('/dashboard');

        } catch (\Exception $e) {
            // Redirect kembali ke login jika ada error
            return redirect('/login')->with('error', 'Login gagal. Silakan coba lagi.');
        }
    }
}
