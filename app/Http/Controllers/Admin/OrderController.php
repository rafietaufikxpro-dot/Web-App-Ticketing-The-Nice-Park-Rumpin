<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use Illuminate\Http\Request;
use Illuminate\View\View;

class OrderController extends Controller
{
    /**
     * Daftar seluruh pesanan pelanggan beserta status pembayaran & E-Ticket (Eager Loading).
     */
    public function index(Request $request): View
    {
        $statusFilter = $request->query('status');
        $typeFilter = $request->query('type');

        $orders = Order::with(['user', 'product', 'schoolSubmission', 'eTicket', 'latestPayment'])
            ->when($statusFilter, fn ($q, $status) => $q->where('status', $status))
            ->when($typeFilter, fn ($q, $type) => $q->where('order_type', $type))
            ->latest()
            ->paginate(15)
            ->withQueryString();

        return view('admin.orders.index', compact('orders', 'statusFilter', 'typeFilter'));
    }

    /**
     * Detail lengkap pesanan untuk Admin.
     */
    public function show(Order $order): View
    {
        $order->load(['user', 'servedByUser', 'product', 'schoolSubmission.reviewer', 'payments', 'eTicket']);

        return view('admin.orders.show', compact('order'));
    }
}
