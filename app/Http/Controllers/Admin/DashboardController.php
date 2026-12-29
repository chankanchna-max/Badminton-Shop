<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Product;
use App\Models\Category;
use App\Models\Order;
use App\Models\User;
use App\Models\Payment;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class DashboardController extends Controller
{
    public function index()
    {
        // Basic Statistics
        $totalProducts = Product::count();

        $totalCategories = Category::count();

        $totalOrders = Order::count();

        $totalCustomers = User::where('role', 'customer')->count();

        // Revenue: paid payments only
        $totalRevenue = Payment::where('status', 'paid')
            ->sum('amount');

        // Orders grouped by status
        $orderStatuses = Order::select('status', DB::raw('COUNT(*) as total'))
            ->groupBy('status')
            ->pluck('total', 'status');

        // Recent Orders
        $recentOrders = Order::with('payment')
            ->latest()
            ->take(5)
            ->get();

        // Sales Chart: last 6 months
        $startDate = Carbon::now()->subMonths(5)->startOfMonth();
        $endDate = Carbon::now()->endOfMonth();

        $monthlySales = Payment::select(
                DB::raw("DATE_FORMAT(paid_at, '%Y-%m') as month"),
                DB::raw('SUM(amount) as total')
            )
            ->where('status', 'paid')
            ->whereNotNull('paid_at')
            ->whereBetween('paid_at', [$startDate, $endDate])
            ->groupBy('month')
            ->orderBy('month')
            ->pluck('total', 'month');

        $chartLabels = [];
        $chartData = [];

        for ($i = 0; $i < 6; $i++) {
            $month = Carbon::now()->subMonths(5 - $i);

            $monthKey = $month->format('Y-m');

            $chartLabels[] = $month->format('M Y');

            $chartData[] = (float) ($monthlySales[$monthKey] ?? 0);
        }

        return view('admin.dashboard', compact(
            'totalProducts',
            'totalCategories',
            'totalOrders',
            'totalCustomers',
            'totalRevenue',
            'orderStatuses',
            'recentOrders',
            'chartLabels',
            'chartData'
        ));
    }
}
