<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Product;
use App\Models\Order;
use App\Models\Customer;
use App\Models\Admin;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function index()
    {
        $totalProducts = Product::count();
        $totalProdukJoki = Product::where('type', 'Joki Game')->count();
        $totalProdukAkun = Product::where('type', 'Akun Game')->count();
        $totalOrders = Order::count();
        $totalCustomers = Customer::count();
        $totalAdmins = Admin::count();
        $recentOrders = Order::latest()->take(5)->get();

        // Monthly orders data for chart
        $monthlyOrders = Order::select(
            DB::raw('MONTH(created_at) as month'),
            DB::raw('YEAR(created_at) as year'),
            DB::raw('COUNT(*) as count')
        )
        ->where('created_at', '>=', now()->subMonths(12))
        ->groupBy('year', 'month')
        ->orderBy('year', 'asc')
        ->orderBy('month', 'asc')
        ->get()
        ->map(function ($item) {
            return [
                'month' => $item->month,
                'year' => $item->year,
                'count' => $item->count,
                'label' => date('M Y', strtotime($item->year . '-' . $item->month . '-01'))
            ];
        });

        return view('admin.dashboard', compact('totalProducts', 'totalProdukJoki', 'totalProdukAkun', 'totalOrders', 'totalCustomers', 'totalAdmins', 'recentOrders', 'monthlyOrders'));
    }
}
