<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class IsAdmin
{
    public function handle(Request $request, Closure $next)
    {
        // Belum login
        if (!Auth::check()) {
            return redirect()->route('login');
        }

        // Login tapi bukan admin
        if (Auth::user()->role !== 'admin') {
            return response()->view('errors.admin-denied', [], 403);
        }

        return $next($request);
    }
}
