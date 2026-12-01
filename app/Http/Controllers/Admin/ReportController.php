<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\StreamedResponse;

class ReportController extends Controller
{
    /**
     * Tampilkan halaman laporan penjualan & rekap kunjungan (hanya pesanan lunas / paid).
     */
    public function index(Request $request): View
    {
        $filters = $this->extractFilters($request);
        $baseQuery = $this->filteredPaidOrdersQuery($filters);

        $summary = [
            'total_orders' => (clone $baseQuery)->count(),
            'total_visitors' => (int) (clone $baseQuery)->sum('quantity'),
            'total_revenue' => (float) (clone $baseQuery)->sum('total_amount'),
            'general_orders' => (clone $baseQuery)->where('order_type', 'general_ticket')->count(),
            'school_orders' => (clone $baseQuery)->where('order_type', 'school_package')->count(),
        ];

        $orders = (clone $baseQuery)
            ->with(['user', 'product', 'schoolSubmission', 'eTicket', 'latestPayment'])
            ->latest()
            ->paginate(15)
            ->withQueryString();

        return view('admin.reports.index', compact('orders', 'summary', 'filters'));
    }

    /**
     * Export laporan penjualan ke PDF.
     */
    public function exportPdf(Request $request): Response
    {
        $filters = $this->extractFilters($request);
        $baseQuery = $this->filteredPaidOrdersQuery($filters);

        $orders = (clone $baseQuery)
            ->with(['user', 'product', 'schoolSubmission', 'eTicket', 'latestPayment'])
            ->latest()
            ->get();

        $summary = [
            'total_orders' => $orders->count(),
            'total_visitors' => (int) $orders->sum('quantity'),
            'total_revenue' => (float) $orders->sum('total_amount'),
            'general_orders' => $orders->where('order_type', 'general_ticket')->count(),
            'school_orders' => $orders->where('order_type', 'school_package')->count(),
        ];

        $pdf = Pdf::loadView('admin.reports.pdf', compact('orders', 'summary', 'filters'))
            ->setPaper('a4', 'landscape');

        $filename = 'Laporan-Penjualan-NicePark-'.now()->format('Ymd-His').'.pdf';

        return $pdf->download($filename);
    }

    /**
     * Export laporan penjualan ke CSV (UTF-8 BOM agar rapi dibuka di Microsoft Excel).
     */
    public function exportCsv(Request $request): StreamedResponse
    {
        $filters = $this->extractFilters($request);
        $orders = $this->filteredPaidOrdersQuery($filters)
            ->with(['user', 'product', 'schoolSubmission', 'eTicket', 'latestPayment'])
            ->latest()
            ->get();

        $filename = 'Laporan-Penjualan-NicePark-'.now()->format('Ymd-His').'.csv';

        return response()->streamDownload(function () use ($orders) {
            $handle = fopen('php://output', 'w');
            // UTF-8 BOM untuk Excel
            fwrite($handle, "\xEF\xBB\xBF");

            fputcsv($handle, [
                'Kode Pesanan',
                'Channel Penjualan',
                'Tanggal Transaksi',
                'Tanggal Kunjungan',
                'Pelanggan',
                'Email',
                'Kategori',
                'Produk / Paket',
                'Nama Sekolah',
                'Jumlah Tiket/Peserta',
                'Harga Satuan (Rp)',
                'Subtotal (Rp)',
                'Nama Promo / Diskon',
                'Potongan Diskon (Rp)',
                'Total Biaya (Rp)',
                'Kode E-Ticket',
                'Status E-Ticket',
            ]);

            foreach ($orders as $order) {
                $subtotal = (float) $order->subtotal_amount > 0
                    ? (float) $order->subtotal_amount
                    : ((float) $order->unit_price * (int) $order->quantity);

                fputcsv($handle, [
                    $order->order_code,
                    $order->salesChannelLabel(),
                    $order->created_at->format('Y-m-d H:i'),
                    $order->visit_date->format('Y-m-d'),
                    $order->displayCustomerName(),
                    $order->user->email,
                    $order->typeLabel(),
                    $order->product->name,
                    $order->schoolSubmission?->school_name ?? '-',
                    $order->quantity,
                    (float) $order->unit_price,
                    $subtotal,
                    $order->hasDiscount() ? ($order->discount_name ?? 'Diskon').' ('.$order->formattedDiscountPercentage().'%)' : '-',
                    (float) $order->discount_amount,
                    (float) $order->total_amount,
                    $order->eTicket?->ticket_code ?? '-',
                    $order->eTicket?->statusLabel() ?? '-',
                ]);
            }

            fclose($handle);
        }, $filename, [
            'Content-Type' => 'text/csv; charset=UTF-8',
        ]);
    }

    /**
     * @return array{start_date: string, end_date: string, type: string}
     */
    private function extractFilters(Request $request): array
    {
        return [
            'start_date' => (string) $request->query('start_date', now()->startOfMonth()->format('Y-m-d')),
            'end_date' => (string) $request->query('end_date', now()->endOfMonth()->format('Y-m-d')),
            'type' => (string) $request->query('type', ''),
        ];
    }

    private function filteredPaidOrdersQuery(array $filters): Builder
    {
        return Order::query()
            ->where('status', 'paid')
            ->when($filters['start_date'] !== '', fn (Builder $q) => $q->whereDate('created_at', '>=', $filters['start_date']))
            ->when($filters['end_date'] !== '', fn (Builder $q) => $q->whereDate('created_at', '<=', $filters['end_date']))
            ->when($filters['type'] !== '', fn (Builder $q) => $q->where('order_type', $filters['type']));
    }
}
