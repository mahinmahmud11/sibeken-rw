<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class EnsureRwContext
{
    public function handle(Request $request, Closure $next)
    {
        $user = Auth::user();

        if ($user && !$user->rw_id && !$user->isAdmin()) {
            Auth::logout();
            return redirect()->route('login')
                ->with('error', 'Akun Anda belum ditetapkan ke RW manapun. Hubungi admin.');
        }

        if ($user && $user->rw_id) {
            app()->instance('current_rw_id', $user->rw_id);
        }

        return $next($request);
    }
}
