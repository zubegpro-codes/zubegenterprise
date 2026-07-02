<?php

namespace App\Http\Controllers;

use App\Models\Sale;
use App\Models\Product;
use App\Models\Staff;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class SaleController extends Controller
{
    public function index()
    {
        return response()->json(Sale::orderBy('created_at', 'desc')->get());
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'product_id' => 'required|exists:products,id',
            'customer' => 'required|string',
            'phone' => 'nullable|string',
            'quantity' => 'required|integer|min:1',
            'amount' => 'required|numeric|min:0',
            'sold_by' => 'required|string',
        ]);

        return DB::transaction(function () use ($validated) {
            $product = Product::findOrFail($validated['product_id']);

            if ($product->stock < $validated['quantity']) {
                return response()->json([
                    'success' => false,
                    'message' => 'Insufficient stock'
                ], 400);
            }

            $sale = Sale::create([
                'product_id' => $product->id,
                'product_name' => $product->name,
                'customer' => $validated['customer'],
                'phone' => $validated['phone'],
                'quantity' => $validated['quantity'],
                'amount' => $validated['amount'],
                'sold_by' => $validated['sold_by'],
            ]);

            $product->decrement('stock', $validated['quantity']);
            $product->increment('sold', $validated['quantity']);

            // Update staff sales count
            Staff::where('name', $validated['sold_by'])->increment('sales_count');

            return response()->json([
                'success' => true,
                'message' => 'Sale recorded successfully',
                'data' => $sale
            ], 201);
        });
    }

    public function destroy(Sale $sale)
    {
        $sale->delete();

        return response()->json([
            'success' => true,
            'message' => 'Sale deleted successfully'
        ]);
    }

    public function stats()
    {
        $today = now()->toDateString();
        $weekAgo = now()->subDays(7)->toDateString();
        $monthStart = now()->startOfMonth()->toDateString();

        $stats = [
            'today' => Sale::whereDate('created_at', $today)->sum('amount'),
            'week' => Sale::whereDate('created_at', '>=', $weekAgo)->sum('amount'),
            'month' => Sale::whereDate('created_at', '>=', $monthStart)->sum('amount'),
            'total' => Sale::sum('amount'),
        ];

        return response()->json($stats);
    }
}