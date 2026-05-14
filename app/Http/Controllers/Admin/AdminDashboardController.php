<?php

namespace App\Http\Controllers\Admin;

use App\Models\User;
use App\Models\Seller;
use App\Models\Order;
use App\Models\Product;
use Illuminate\Http\Request;

class AdminDashboardController
{
    public function index()
    {
        $stats = [
            'total_users' => User::count(),
            'total_sellers' => Seller::count(),
            'total_orders' => Order::count(),
            'total_products' => Product::count(),
            'total_revenue' => Order::where('status', 'delivered')->sum('total_amount'),
            'pending_approvals' => Product::where('is_active', false)->count(),
            'unverified_sellers' => Seller::where('is_verified', false)->count(),
        ];

        return response()->json(['data' => $stats]);
    }

    public function getUsers(Request $request)
    {
        $users = User::with('seller')
            ->when($request->search, function ($query) {
                $query->where('name', 'like', '%' . request('search') . '%')
                    ->orWhere('email', 'like', '%' . request('search') . '%');
            })
            ->orderBy('created_at', 'desc')
            ->paginate(20);

        return response()->json(['data' => $users]);
    }

    public function banUser(Request $request, User $user)
    {
        $validated = $request->validate([
            'status' => 'required|in:active,suspended,inactive',
            'reason' => 'nullable|string',
        ]);

        $user->update(['status' => $validated['status']]);

        return response()->json([
            'message' => 'User status updated',
            'data' => $user,
        ]);
    }

    public function approveSeller(Request $request, Seller $seller)
    {
        $seller->update([
            'is_verified' => true,
            'verification_date' => now(),
        ]);

        return response()->json([
            'message' => 'Seller approved',
            'data' => $seller,
        ]);
    }

    public function getOrderStats()
    {
        $stats = [
            'pending' => Order::where('status', 'pending')->count(),
            'paid' => Order::where('status', 'paid')->count(),
            'processing' => Order::where('status', 'processing')->count(),
            'shipped' => Order::where('status', 'shipped')->count(),
            'delivered' => Order::where('status', 'delivered')->count(),
            'cancelled' => Order::where('status', 'cancelled')->count(),
        ];

        return response()->json(['data' => $stats]);
    }

    public function getRevenueStats(Request $request)
    {
        $days = $request->days ?? 30;
        $revenue = Order::where('status', 'delivered')
            ->where('created_at', '>=', now()->subDays($days))
            ->selectRaw('DATE(created_at) as date, SUM(total_amount) as total')
            ->groupBy('date')
            ->orderBy('date')
            ->get();

        return response()->json(['data' => $revenue]);
    }

    public function getTopSellers()
    {
        $sellers = Seller::withCount('products')
            ->with('user')
            ->orderBy('total_sales', 'desc')
            ->limit(10)
            ->get();

        return response()->json(['data' => $sellers]);
    }

    public function getTopProducts()
    {
        $products = Product::with('seller')
            ->orderBy('total_sold', 'desc')
            ->limit(10)
            ->get();

        return response()->json(['data' => $products]);
    }

    public function getRecentTransactions()
    {
        $transactions = \App\Models\Transaction::with('wallet.user')
            ->orderBy('created_at', 'desc')
            ->limit(20)
            ->get();

        return response()->json(['data' => $transactions]);
    }
}
