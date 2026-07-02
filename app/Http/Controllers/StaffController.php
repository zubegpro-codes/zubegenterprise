<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Sale;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Log;

class StaffController extends Controller
{
    /**
     * Get all team members.
     */
    public function index()
    {
        try {
            // ✅ Get all users with team roles
            $users = User::whereIn('role', ['super_admin', 'admin', 'staff', 'manager', 'sales', 'support'])
                ->orderBy('name', 'asc')
                ->get();

            $data = $users->map(function ($user) {
                return [
                    'id'          => $user->id,
                    'name'        => $user->name,
                    'email'       => $user->email,
                    'phone'       => $user->phone ?? 'N/A',
                    'role'        => $user->role,
                    'role_label'  => ucwords(str_replace('_', ' ', $user->role)),
                    'status'      => $user->status ?? 'active',
                    'sales_count' => Sale::where('sold_by', $user->name)->count(),
                    'last_login'  => $user->last_login ?? null,
                    'created_at'  => $user->created_at,
                ];
            });

            return response()->json($data);

        } catch (\Exception $e) {
            Log::error('Staff fetch failed', [
                'error' => $e->getMessage(),
                'line'  => $e->getLine(),
                'file'  => $e->getFile(),
            ]);
            
            return response()->json([
                'success' => false,
                'message' => 'Failed to load staff: ' . $e->getMessage(),
            ], 500);
        }
    }

    /**
     * Create a new team member.
     */
    public function store(Request $request)
    {
        try {
            $validated = $request->validate([
                'name'     => 'required|string|max:255',
                'email'    => 'required|email|unique:users,email',
                'phone'    => 'nullable|string|max:20',
                'role'     => 'required|string|in:super_admin,admin,staff,manager,sales,support',
                'status'   => 'nullable|string',
                'password' => 'nullable|string|min:8',
            ]);

            $password = $validated['password'] ?? 'password123';

            $user = User::create([
                'name'              => $validated['name'],
                'email'             => $validated['email'],
                'phone'             => $validated['phone'] ?? null,
                'role'              => $validated['role'],
                'status'            => $validated['status'] ?? 'active',
                'password'          => Hash::make($password),
                'email_verified_at' => now(),
            ]);

            return response()->json([
                'success' => true,
                'message' => 'Team member created successfully',
                'data'    => $user,
            ], 201);

        } catch (\Illuminate\Validation\ValidationException $e) {
            return response()->json([
                'success' => false,
                'message' => 'Validation failed',
                'errors'  => $e->errors(),
            ], 422);

        } catch (\Exception $e) {
            Log::error('Staff creation failed', ['error' => $e->getMessage()]);
            return response()->json([
                'success' => false,
                'message' => 'Failed to create: ' . $e->getMessage(),
            ], 500);
        }
    }

    /**
     * Update a team member.
     */
    public function update(Request $request, User $user)
    {
        try {
            $validated = $request->validate([
                'name'   => 'required|string|max:255',
                'email'  => 'required|email|unique:users,email,' . $user->id,
                'phone'  => 'nullable|string|max:20',
                'role'   => 'required|string|in:super_admin,admin,staff,manager,sales,support',
                'status' => 'nullable|string',
            ]);

            $user->update([
                'name'   => $validated['name'],
                'email'  => $validated['email'],
                'phone'  => $validated['phone'] ?? $user->phone,
                'role'   => $validated['role'],
                'status' => $validated['status'] ?? ($user->status ?? 'active'),
            ]);

            return response()->json([
                'success' => true,
                'message' => 'Team member updated successfully',
                'data'    => $user->fresh(),
            ]);

        } catch (\Illuminate\Validation\ValidationException $e) {
            return response()->json([
                'success' => false,
                'message' => 'Validation failed',
                'errors'  => $e->errors(),
            ], 422);

        } catch (\Exception $e) {
            Log::error('Staff update failed', ['error' => $e->getMessage()]);
            return response()->json([
                'success' => false,
                'message' => 'Failed to update: ' . $e->getMessage(),
            ], 500);
        }
    }

    /**
     * Delete a team member.
     */
    public function destroy(User $user)
    {
        try {
            $currentUser = Auth::user();

            if (!$currentUser) {
                return response()->json([
                    'success' => false,
                    'message' => 'You must be logged in.',
                ], 401);
            }

            if ($currentUser->role !== 'super_admin') {
                return response()->json([
                    'success' => false,
                    'message' => 'Only Super Admins can delete team members.',
                ], 403);
            }

            if ($user->id === $currentUser->id) {
                return response()->json([
                    'success' => false,
                    'message' => 'You cannot delete your own account.',
                ], 400);
            }

            if ($user->role === 'super_admin') {
                $remaining = User::where('role', 'super_admin')
                    ->where('id', '!=', $user->id)
                    ->count();

                if ($remaining === 0) {
                    return response()->json([
                        'success' => false,
                        'message' => 'Cannot delete the last Super Admin.',
                    ], 400);
                }
            }

            $user->delete();

            return response()->json([
                'success' => true,
                'message' => 'Team member deleted successfully',
            ]);

        } catch (\Exception $e) {
            Log::error('Staff delete failed', ['error' => $e->getMessage()]);
            return response()->json([
                'success' => false,
                'message' => 'Failed to delete: ' . $e->getMessage(),
            ], 500);
        }
    }
}