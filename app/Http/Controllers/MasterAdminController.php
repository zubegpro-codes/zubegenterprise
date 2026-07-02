<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Str;

class MasterAdminController extends Controller
{
    /**
     * Display the hidden master panel.
     * Returns the new_html.html view.
     */
    public function showPanel(Request $request, $path)
    {
        // Check if master panel is enabled
        if (!config('app.master_panel_enabled', false)) {
            abort(404);
        }

        // Verify the URL path matches
        if ($path !== config('app.master_panel_path')) {
            abort(404);
        }

        return view('new_html'); // Returns resources/views/new_html.blade.php
    }

    /**
     * Verify the master secret code.
     * Used to unlock the panel after page loads.
     */
    public function verifySecret(Request $request)
    {
        // Rate limit: 5 attempts per minute per IP
        $key = 'master-verify:' . $request->ip();
        
        if (RateLimiter::tooManyAttempts($key, 5)) {
            $seconds = RateLimiter::availableIn($key);
            
            Log::warning('Master panel: Too many verification attempts', [
                'ip' => $request->ip(),
            ]);
            
            return response()->json([
                'success' => false,
                'message' => "Too many attempts. Try again in {$seconds} seconds.",
            ], 429);
        }

        RateLimiter::hit($key, 60);

        $providedSecret = $request->input('secret');
        $masterSecret   = config('app.master_admin_secret');

        if (empty($providedSecret) || empty($masterSecret)) {
            return response()->json([
                'success' => false,
                'message' => 'Invalid request.',
            ], 400);
        }

        // Use hash_equals for timing-attack-safe comparison
        if (!hash_equals($masterSecret, $providedSecret)) {
            Log::warning('Master panel: Failed authentication', [
                'ip'         => $request->ip(),
                'user_agent' => $request->userAgent(),
            ]);
            
            return response()->json([
                'success' => false,
                'message' => 'Invalid secret code.',
            ], 401);
        }

        // Clear rate limiter on success
        RateLimiter::clear($key);

        // Generate a session token for this admin session
        $sessionToken = Str::random(64);
        session(['master_admin_token' => $sessionToken]);
        session(['master_admin_verified_at' => now()]);

        Log::info('Master panel: Successful authentication', [
            'ip' => $request->ip(),
        ]);

        return response()->json([
            'success'      => true,
            'message'      => 'Access granted',
            'session_token' => $sessionToken,
            'users'        => $this->getUsersList(),
        ]);
    }

    /**
     * Change a user's password.
     */
    public function changePassword(Request $request)
    {
        if (!$this->isAuthenticated($request)) {
            return response()->json([
                'success' => false,
                'message' => 'Unauthorized',
            ], 401);
        }

        $request->validate([
            'user_id'      => 'required|integer|exists:users,id',
            'new_password' => 'required|string|min:8',
        ]);

        $user = User::findOrFail($request->user_id);
        $user->password = Hash::make($request->new_password);
        
        // If your User model has these flags from earlier setup
        if (isset($user->force_password_change)) {
            $user->force_password_change = false;
        }
        if (isset($user->is_default_account)) {
            $user->is_default_account = false;
        }
        
        $user->save();

        Log::info('Master panel: Password changed', [
            'user_id'    => $user->id,
            'user_email' => $user->email,
            'ip'         => $request->ip(),
        ]);

        return response()->json([
            'success' => true,
            'message' => "Password for {$user->email} changed successfully!",
            'users'   => $this->getUsersList(),
        ]);
    }

    /**
     * Create a new staff account.
     */
    public function createStaff(Request $request)
    {
        if (!$this->isAuthenticated($request)) {
            return response()->json([
                'success' => false,
                'message' => 'Unauthorized',
            ], 401);
        }

        $request->validate([
            'name'     => 'required|string|max:100',
            'email'    => 'required|email|unique:users,email',
            'password' => 'required|string|min:8',
            'role'     => 'nullable|string|in:admin,staff,super_admin',
        ]);

        $user = User::create([
            'name'              => $request->name,
            'email'             => $request->email,
            'password'          => Hash::make($request->password),
            'role'              => $request->role ?? 'staff',
            'email_verified_at' => now(),
        ]);

        Log::info('Master panel: Staff account created', [
            'user_id'    => $user->id,
            'user_email' => $user->email,
            'role'       => $user->role,
            'ip'         => $request->ip(),
        ]);

        return response()->json([
            'success' => true,
            'message' => "Staff account '{$user->email}' created successfully!",
            'user'    => [
                'id'    => $user->id,
                'name'  => $user->name,
                'email' => $user->email,
                'role'  => $user->role,
            ],
            'users'   => $this->getUsersList(),
        ]);
    }

    /**
     * Delete a user account.
     */
    public function deleteUser(Request $request)
    {
        if (!$this->isAuthenticated($request)) {
            return response()->json([
                'success' => false,
                'message' => 'Unauthorized',
            ], 401);
        }

        $request->validate([
            'user_id' => 'required|integer|exists:users,id',
        ]);

        $user = User::findOrFail($request->user_id);
        $userEmail = $user->email;

        // Safety: prevent deleting the last super_admin
        if (isset($user->role) && $user->role === 'super_admin') {
            $remainingSuperAdmins = User::where('role', 'super_admin')
                ->where('id', '!=', $user->id)
                ->count();
            
            if ($remainingSuperAdmins === 0) {
                return response()->json([
                    'success' => false,
                    'message' => 'Cannot delete the last super admin account!',
                ], 400);
            }
        }

        $user->delete();

        Log::info('Master panel: User deleted', [
            'user_email' => $userEmail,
            'ip'         => $request->ip(),
        ]);

        return response()->json([
            'success' => true,
            'message' => "User '{$userEmail}' deleted successfully!",
            'users'   => $this->getUsersList(),
        ]);
    }

    /**
     * Generate a strong random password.
     */
    public function generatePassword(Request $request)
    {
        if (!$this->isAuthenticated($request)) {
            return response()->json([
                'success' => false,
                'message' => 'Unauthorized',
            ], 401);
        }

        $length = (int) $request->input('length', 16);
        $length = max(12, min(64, $length)); // Between 12-64 chars

        $upper   = 'ABCDEFGHJKLMNPQRSTUVWXYZ'; // No I or O
        $lower   = 'abcdefghijkmnpqrstuvwxyz'; // No l or o
        $numbers = '23456789';                  // No 0 or 1
        $special = '!@#$%^&*';

        $all = $upper . $lower . $numbers . $special;

        // Guarantee at least one of each type
        $password = [
            $upper[random_int(0, strlen($upper) - 1)],
            $lower[random_int(0, strlen($lower) - 1)],
            $numbers[random_int(0, strlen($numbers) - 1)],
            $special[random_int(0, strlen($special) - 1)],
        ];

        for ($i = 4; $i < $length; $i++) {
            $password[] = $all[random_int(0, strlen($all) - 1)];
        }

        shuffle($password);

        return response()->json([
            'success'  => true,
            'password' => implode('', $password),
        ]);
    }

    /**
     * Logout from master panel.
     */
    public function logout(Request $request)
    {
        session()->forget(['master_admin_token', 'master_admin_verified_at']);

        return response()->json([
            'success' => true,
            'message' => 'Logged out',
        ]);
    }

    // =================================================================
    // PRIVATE HELPERS
    // =================================================================

    private function isAuthenticated(Request $request): bool
    {
        $sessionToken = session('master_admin_token');
        $verifiedAt   = session('master_admin_verified_at');

        if (!$sessionToken || !$verifiedAt) {
            return false;
        }

        // Session expires after 30 minutes of inactivity
        if (now()->diffInMinutes($verifiedAt) > 30) {
            session()->forget(['master_admin_token', 'master_admin_verified_at']);
            return false;
        }

        // Refresh the timestamp on each authenticated request
        session(['master_admin_verified_at' => now()]);

        return true;
    }

    private function getUsersList(): array
    {
        return User::orderBy('id', 'desc')
            ->get(['id', 'name', 'email', 'role', 'created_at', 'last_login'])
            ->map(function ($user) {
                return [
                    'id'         => $user->id,
                    'name'       => $user->name,
                    'email'      => $user->email,
                    'role'       => $user->role ?? 'user',
                    'created_at' => $user->created_at?->format('M d, Y'),
                    'last_login' => $user->last_login?->diffForHumans(),
                ];
            })
            ->toArray();
    }
}