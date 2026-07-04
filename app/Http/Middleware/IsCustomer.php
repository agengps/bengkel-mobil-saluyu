<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class IsCustomer
{
    public function handle(Request $request, Closure $next)
    {
        if (!Auth::check()) {
            return redirect()->route('login');
        }

        // Jika ADMIN masuk halaman customer
        if (Auth::user()->role === 'admin') {
            return response()->view('errors.customer-denied', [], 403);
        }

        return $next($request);
    }
}
