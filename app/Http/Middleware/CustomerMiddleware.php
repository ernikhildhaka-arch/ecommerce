<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class CustomerMiddleware
{
    /**
     * Handle an incoming request.
     */
    public function handle(Request $request, Closure $next): Response
    {
        if (!Auth::check()) {
            return redirect()->route('login');
        }

        if (Auth::user()->role === 'customer') {
            return $next($request);
        }

        // If admin tries to access customer routes, redirect to admin dashboard
        return redirect()->route('admin.dashboard')->with('error', 'Redirected to admin dashboard.');
    }
}
