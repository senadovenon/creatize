<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class ClientGuest
{
    public function handle(Request $request, Closure $next): Response
    {
        if (! Auth::check()) {
            return $next($request);
        }

        $role = Auth::user()->role;

        // Déjà connecté en client
        if (in_array($role, ['creator', 'advertiser'], true)) {
            return redirect()->route('client.dashboard');
        }

        // Connecté en admin
        if ($role === 'admin') {
            return redirect()->route('admin.dashboard');
        }

        // Sécurité fallback
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return $next($request);
    }
}