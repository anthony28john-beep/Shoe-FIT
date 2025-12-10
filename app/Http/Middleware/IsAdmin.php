<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Session;

class IsAdmin
{
    /**
     * Handle an incoming request.
     */
    public function handle(Request $request, Closure $next)
    {
        // Retrieve user information from session
        $userId = Session::get('user_id');
        $userRole = Session::get('user_role');

        // If not logged in or not admin, deny access
        if (!$userId || $userRole !== 'admin') {
            return redirect('/login')->with('error', 'Access denied.');
        }

        // Allow admin user to proceed
        return $next($request);
    }
}
