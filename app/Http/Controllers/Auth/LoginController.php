<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Http\Requests\Auth\LoginRequest;
use App\Services\AktivitasService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class LoginController extends Controller
{
    public function create(): View
    {
        return view('auth.login');
    }

    public function store(LoginRequest $request): RedirectResponse
    {
        $request->authenticate();
        $request->session()->regenerate();

        AktivitasService::log('auth.login', 'Login ke sistem', [
            'ip' => $request->ip(),
        ]);

        auth()->user()->update(['last_login_at' => now()]);

        $intended = session()->pull('url.intended', route('dashboard'));
        return redirect($intended);
    }

    public function destroy(Request $request): RedirectResponse
    {
        AktivitasService::log('auth.logout', 'Logout dari sistem');
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect()->route('login');
    }
}
