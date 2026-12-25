<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class EnsureAccountIsActive
{
    public function handle(Request $request, Closure $next)
    {
        if ($request->user() && ! $request->user()->is_active) {
            Auth::logout();
            $request->session()->invalidate();

            return redirect()->route('login')->withErrors(['email' => 'Ce compte est désactivé.']);
        }

        $response = $next($request);

        // Les pages médicales ne doivent pas rester dans le cache du navigateur.
        $response->headers->set('Cache-Control', 'no-store, private');

        return $response;
    }
}
