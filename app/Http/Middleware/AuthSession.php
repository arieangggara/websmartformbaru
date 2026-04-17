<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

class AuthSession
{
    public function handle(Request $request, Closure $next)
    {
        if (!session()->has('user') || !is_array(session('user'))) {
            return redirect()->route('login'); // ✅ FIX DI SINI
        }

        return $next($request);
    }
}