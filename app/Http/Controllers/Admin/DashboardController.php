<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\Product;
use App\Models\User;
use App\Models\Setting;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function index()
    {
        $totalOrders    = Order::count();
        $totalProducts  = Product::count();
        $totalCustomers = User::where('is_admin', 0)->count();

        $totalSales   = Order::where('payment_status', 'paid')->sum('total_amount');
        $todaySales   = Order::where('payment_status', 'paid')
                            ->whereDate('created_at', today())->sum('total_amount');

        $pendingOrders   = Order::where('status', 'pending')->count();
        $completedOrders = Order::where('status', 'delivered')->count();

        $lowStockCount    = Product::where('stock', '<=', 10)->count();
        $lowStockProducts = Product::where('stock', '<=', 10)
                                ->orderBy('stock')->take(5)->get();

        $recentOrders    = Order::with('user')->latest()->take(8)->get();
        $recentCustomers = User::where('is_admin', 0)->latest()->take(5)->get();

        $monthlySales = Order::select(
                DB::raw('MONTH(created_at) as month'),
                DB::raw('SUM(total_amount) as total')
            )
            ->where('payment_status', 'paid')
            ->whereYear('created_at', date('Y'))
            ->groupBy('month')
            ->orderBy('month')
            ->pluck('total', 'month');

        $dailySales = Order::select(
                DB::raw('DATE(created_at) as date'),
                DB::raw('SUM(total_amount) as total')
            )
            ->where('payment_status', 'paid')
            ->whereBetween('created_at', [now()->subDays(6), now()])
            ->groupBy('date')
            ->orderBy('date')
            ->pluck('total', 'date');

        $weeklySales = Order::select(
                DB::raw('WEEK(created_at) as week'),
                DB::raw('SUM(total_amount) as total')
            )
            ->where('payment_status', 'paid')
            ->whereMonth('created_at', date('m'))
            ->groupBy('week')
            ->orderBy('week')
            ->pluck('total', 'week');

        return view('admin.dashboard', compact(
            'totalOrders', 'totalProducts', 'totalCustomers',
            'totalSales', 'todaySales', 'pendingOrders', 'completedOrders',
            'lowStockCount', 'lowStockProducts', 'recentOrders',
            'recentCustomers', 'monthlySales', 'dailySales', 'weeklySales'
        ));
    }

    public function settings()
    {
        $settings = Setting::pluck('value', 'key')->all();
        return view('admin.settings.index', compact('settings')); // ✅ FIXED
    }

    public function updateSettings(Request $request)
    {
        $data = $request->except(['_token', 'store_logo']);

        if ($request->hasFile('store_logo')) {
            $path = $request->file('store_logo')->store('settings', 'public');
            $data['store_logo'] = $path;
        }

        // Handle switches that are omitted when unchecked
        $switches = ['cod_enabled', 'notify_new_order', 'notify_low_stock', 'notify_new_customer'];
        foreach ($switches as $switch) {
            $data[$switch] = $request->has($switch) ? '1' : '0';
        }

        foreach ($data as $key => $value) {
            Setting::updateOrCreate(
                ['key' => $key],
                ['value' => $value]
            );
        }

        return redirect()->back()->with('success', 'Settings saved successfully!');
    }
}