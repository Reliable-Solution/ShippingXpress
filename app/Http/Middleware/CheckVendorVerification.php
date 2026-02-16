<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class CheckVendorVerification
{
    public function handle(Request $request, Closure $next)
    {
        if (Auth::check() && Auth::user()->type == 1) {
            if (Auth::user()->is_verify != '1') {
                return redirect()->route('dashboard')->with('error', 'You don\'t have approval to access this module , Please wait for admin approval.');
            }
        }

        return $next($request);
    }
}
