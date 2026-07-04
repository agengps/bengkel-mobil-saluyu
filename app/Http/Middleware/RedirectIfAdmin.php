<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class RedirectIfAdmin
{
    public function handle(Request $request, Closure $next)
    {
        // Jika user login & role admin & akses halaman utama
        if (
            Auth::check() &&
            Auth::user()->role === 'admin' &&
            $request->is('/')
        ) {
            return redirect()->route('admin.dashboard');
        }

        return $next($request);
    }
}
