<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class EnsureClientRole
{
    public function handle(Request $request, Closure $next): Response
    {
        if (! Auth::check()) {
            return redirect()->route('client.login');
        }

        if (! in_array(Auth::user()->role, ['creator', 'advertiser'], true)) {
            abort(403, "Accès refusé à l'espace client.");
        }

        return $next($request);
    }
}