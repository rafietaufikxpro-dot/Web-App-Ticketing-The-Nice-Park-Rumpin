<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\Product;
use Illuminate\Support\Carbon;
use Illuminate\View\View;

class DashboardController extends Controller
{
    /**
     * Tampilkan halaman utama Dashboard Admin dengan statistik, grafik, & pesanan terbaru (Eager Loading).
     */
    public function index(): View
    {
        $stats = [
            'active_products' => Product::where('is_active', true)->count(),
            'pending_school_submissions' => Order::where('order_type', 'school_package')
                ->where('status', 'pending_approval')
                ->count(),
            'paid_orders' => Order::where('status', 'paid')->count(),
            'total_revenue' => (float) Order::where('status', 'paid')->sum('total_amount'),
        ];

        // Data Grafik 1: Pendapatan Lunas 7 Hari Terakhir
        $startDate = now()->subDays(6)->startOfDay();
        $paidLast7Days = Order::where('status', 'paid')
            ->where('created_at', '>=', $startDate)
            ->get(['total_amount', 'created_at']);

        $revenueByDate = $paidLast7Days->groupBy(
            fn (Order $order) => $order->created_at->format('Y-m-d')
        )->map(fn ($group) => (float) $group->sum('total_amount'));

        $dailyLabels = [];
        $dailyRevenues = [];

        for ($i = 6; $i >= 0; $i--) {
            $day = Carbon::now()->subDays($i);
            $key = $day->format('Y-m-d');
            $dailyLabels[] = $day->format('d M');
            $dailyRevenues[] = (float) ($revenueByDate[$key] ?? 0);
        }

        // Data Grafik 2: Perbandingan Pesanan Lunas (Tiket Umum vs Paket Sekolah)
        $generalPaidCount = Order::where('status', 'paid')->where('order_type', 'general_ticket')->count();
        $schoolPaidCount = Order::where('status', 'paid')->where('order_type', 'school_package')->count();

        $chartData = [
            'daily_labels' => $dailyLabels,
            'daily_revenues' => $dailyRevenues,
            'category_labels' => ['Tiket Umum', 'Paket Sekolah'],
            'category_counts' => [$generalPaidCount, $schoolPaidCount],
        ];

        $recentOrders = Order::with(['user', 'product', 'schoolSubmission', 'eTicket'])
            ->latest()
            ->take(7)
            ->get();

        return view('admin.dashboard', compact('stats', 'chartData', 'recentOrders'));
    }
}
