<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Sale;
use App\Models\User;
use App\Models\Subscriber;
use App\Models\Event;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    /**
     * Display the main dashboard page.
     */
    public function index()
    {
        // ✅ Get ALL team members (super_admin, admin, staff)
        $teamMembers = User::whereIn('role', ['super_admin', 'admin', 'staff'])
            ->orderByRaw("FIELD(role, 'super_admin', 'admin', 'staff')")
            ->orderBy('name', 'asc')
            ->get();

        // Statistics
        $stats = [
            'products_count'    => Product::count(),
            'sales_total'       => Sale::sum('amount'),
            'subscribers_count' => Subscriber::count(),
            'events_count'      => class_exists(Event::class) ? Event::count() : 0,
            
            // Team stats
            'total_team'   => $teamMembers->count(),
            'super_admins' => $teamMembers->where('role', 'super_admin')->count(),
            'admins'       => $teamMembers->where('role', 'admin')->count(),
            'staff'        => $teamMembers->where('role', 'staff')->count(),
        ];

        // Category stats
        $products = Product::all();
        $categoryStats = [
            'laptops'     => $products->where('category', 'laptops')->count(),
            'phones'      => $products->where('category', 'phones')->count(),
            'accessories' => $products->where('category', 'accessories')->count(),
        ];

        return view('dashboard', compact('teamMembers', 'stats', 'categoryStats'));
    }

    /**
     * Return dashboard stats as JSON (for AJAX calls).
     */
    public function stats()
    {
        $products = Product::all();
        
        $categoryStats = [
            'laptops'     => $products->where('category', 'laptops')->count(),
            'phones'      => $products->where('category', 'phones')->count(),
            'accessories' => $products->where('category', 'accessories')->count(),
        ];

        return response()->json([
            'products_count'    => Product::count(),
            'sales_total'       => Sale::sum('amount'),
            'staff_count'       => \App\Models\User::whereIn('role', ['super_admin', 'admin', 'staff'])->count(),  // ✅ NEW
            'subscribers_count' => Subscriber::count(),
            'category_stats'    => $categoryStats,
        ]);
    }
    /**
     * Return all team members as JSON.
     */
    public function teamMembers()
    {
        $members = User::whereIn('role', ['super_admin', 'admin', 'staff'])
            ->orderByRaw("FIELD(role, 'super_admin', 'admin', 'staff')")
            ->orderBy('name', 'asc')
            ->get(['id', 'name', 'email', 'role', 'created_at', 'last_login']);

        return response()->json([
            'success' => true,
            'members' => $members,
            'total'   => $members->count(),
        ]);
    }
}