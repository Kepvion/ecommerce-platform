<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class CustomerAuthenticate
{
    public function handle(Request $request, Closure $next): Response
    {
        if (!Auth::guard('web')->check()) {
            session(['url.intended' => url()->current()]);
            return redirect()->route('login')->with('error', 'Please log in to continue.');
        }

        if (!Auth::guard('web')->user()->is_active) {
            Auth::guard('web')->logout();
            return redirect()->route('login')->with('error', 'Your account has been deactivated.');
        }

        return $next($request);
    }
}
