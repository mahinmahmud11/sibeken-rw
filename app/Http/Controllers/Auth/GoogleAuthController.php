<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Services\AktivitasService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Laravel\Socialite\Facades\Socialite;

class GoogleAuthController extends Controller
{
    public function redirect()
    {
        return Socialite::driver('google')
            ->scopes(['openid', 'profile', 'email'])
            ->redirect();
    }

    public function callback(Request $request)
    {
        try {
            $googleUser = Socialite::driver('google')->user();
        } catch (\Exception $e) {
            return redirect()->route('login')
                ->with('error', 'Login Google gagal. Silakan coba lagi.');
        }

        $user = User::where('email', $googleUser->getEmail())
            ->where('is_active', true)
            ->first();

        if (!$user) {
            return redirect()->route('login')
                ->with('error', 'Akun Google ini belum terdaftar di sistem. Hubungi pengurus RW Anda.');
        }

        $user->update([
            'google_id'   => $googleUser->getId(),
            'avatar_path' => $user->avatar_path ?? $googleUser->getAvatar(),
            'last_login_at' => now(),
        ]);

        Auth::login($user, true);
        $request->session()->regenerate();

        AktivitasService::log('auth.login_google', 'Login via Google');

        return redirect()->route('dashboard');
    }
}
