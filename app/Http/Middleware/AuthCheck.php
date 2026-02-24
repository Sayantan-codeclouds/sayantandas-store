<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AuthCheck
{
    public function handle(Request $request, Closure $next)
    {

       if (Auth::check() && Auth::user()->isBlocked()) {
    Auth::logout();

    return redirect()->route('login')
        ->withErrors([
            'email' => 'Your account has been blocked.',
        ]);
}
        // IF user is not logged in
        if (! Auth::check()) {
            // For normal pages → redirect to login
            if (!$request->expectsJson()) {
                return redirect('/login')->with('error', 'Please login first.');
            }

            // For API/AJAX like Razorpay create-order
            return response()->json(['error' => 'Unauthenticated'], 401);
        }

        return $next($request);
    }
}
