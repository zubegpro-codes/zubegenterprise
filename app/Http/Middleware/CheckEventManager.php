<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;
use App\Models\User;

class CheckEventManager
{
    /**
     * Handle an incoming request.
     */
    public function handle(Request $request, Closure $next): Response
    {
        // Check if user is logged in
        if (!auth()->check()) {
            if ($request->ajax() || $request->wantsJson()) {
                return response()->json([
                    'success' => false,
                    'message' => 'You must be logged in to perform this action.',
                ], 401);
            }
            
            return redirect()->route('login');
        }

        // Get the user with proper type hint
        /** @var User $user */
        $user = auth()->user();

        // Check if user has permission
        if (!$user->canManageEvents()) {
            if ($request->ajax() || $request->wantsJson()) {
                return response()->json([
                    'success' => false,
                    'message' => 'You do not have permission to perform this action.',
                ], 403);
            }
            
            abort(403, 'You do not have permission to perform this action.');
        }

        return $next($request);
    }
}