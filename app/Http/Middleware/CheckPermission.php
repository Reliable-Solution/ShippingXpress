<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class CheckPermission
{
    public function handle(Request $request, Closure $next, $module, $action = 'view')
    {
        $user = Auth::user();

        if (!$user) {
            return redirect()->route('login');
        }

        // Admin (type=0) and Vendor (type=1) have all permissions
        if ($user->type == 0 || $user->type == 1) {
            return $next($request);
        }

        // Only check permissions for Staff (type=2)
        if ($user->type == 2) {
            // Check if user is active
            if (isset($user->status) && $user->status == 0) {
                return redirect()->route('dashboard')->with('error', 'Your account is inactive');
            }

            // Check if user has permission
            if (!$user->hasPermission($module, $action)) {
                return redirect()->back()->with('error', 'You don\'t have permission to access this module');
            }
        }

        return $next($request);
    }
}
