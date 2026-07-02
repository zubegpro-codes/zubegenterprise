<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;
use Illuminate\Support\Facades\Auth;

class AdminMiddleware
{
    /**
     * Handle an incoming request.
     *
     * Allows access for: super_admin, admin, and staff roles.
     */
    public function handle(Request $request, Closure $next): Response
    {
        // Check if user is logged in
        if (!Auth::check()) {
            return redirect()->route('login')
                ->with('error', 'Please login to access the admin area.');
        }

        // ✅ Allow super_admin, admin, AND staff
        $allowedRoles = ['super_admin', 'admin', 'staff'];
        
        if (!in_array(Auth::user()->role, $allowedRoles)) {
            // If user has none of the allowed roles, redirect to home
            return redirect('/')
                ->with('error', 'You do not have permission to access that area.');
        }

        return $next($request);
    }
}