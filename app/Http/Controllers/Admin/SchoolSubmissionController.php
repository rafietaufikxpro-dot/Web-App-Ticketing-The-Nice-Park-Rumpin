<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\ReviewSchoolSubmissionRequest;
use App\Models\ActivityLog;
use App\Models\Order;
use App\Models\SchoolSubmission;
use App\Services\FonnteWhatsAppService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class SchoolSubmissionController extends Controller
{
    /**
     * Agenda / Jadwal Kedatangan Rombongan Sekolah (Hari Ini, 7 Hari, Bulan Ini, Semua Mendatang).
     */
    public function schedule(Request $request): View
    {
        $range = (string) $request->query('range', 'week');

        $query = Order::with(['schoolSubmission', 'product', 'eTicket'])
            ->where('order_type', 'school_package')
            ->whereIn('status', ['approved', 'pending_payment', 'paid'])
            ->whereHas('schoolSubmission');

        if ($range === 'today') {
            $query->whereDate('visit_date', today());
        } elseif ($range === 'week') {
            $query->whereBetween('visit_date', [today()->toDateString(), today()->addDays(7)->toDateString()]);
        } elseif ($range === 'month') {
            $query->whereBetween('visit_date', [today()->startOfMonth()->toDateString(), today()->endOfMonth()->toDateString()]);
        } else {
            $query->whereDate('visit_date', '>=', today());
        }

        $orders = $query->orderBy('visit_date')->orderBy('id')->get();

        $summary = [
            'total_groups' => $orders->count(),
            'total_students' => (int) $orders->sum('quantity'),
            'paid_groups' => $orders->where('status', 'paid')->count(),
            'unpaid_groups' => $orders->whereIn('status', ['approved', 'pending_payment'])->count(),
        ];

        $groupedByDate = $orders->groupBy(fn (Order $order) => $order->visit_date->format('Y-m-d'));

        return view('admin.school-submissions.schedule', compact('groupedByDate', 'summary', 'range'));
    }

    /**
     * Daftar pengajuan kunjungan sekolah (Eager Loading).
     */
    public function index(Request $request): View
    {
        $statusFilter = $request->query('status');

        $submissions = SchoolSubmission::with(['order.user', 'order.product', 'reviewer'])
            ->when($statusFilter, function ($query, $status) {
                $query->whereHas('order', fn ($q) => $q->where('status', $status));
            })
            ->latest()
            ->paginate(10)
            ->withQueryString();

        return view('admin.school-submissions.index', compact('submissions', 'statusFilter'));
    }

    /**
     * Detail pengajuan kunjungan sekolah untuk ditinjau Admin.
     */
    public function show(SchoolSubmission $schoolSubmission): View
    {
        $schoolSubmission->load(['order.user', 'order.product', 'order.eTicket', 'reviewer']);

        return view('admin.school-submissions.show', compact('schoolSubmission'));
    }

    /**
     * Setujui pengajuan paket kunjungan sekolah.
     */
    public function approve(ReviewSchoolSubmissionRequest $request, SchoolSubmission $schoolSubmission, FonnteWhatsAppService $whatsApp): RedirectResponse
    {
        $order = $schoolSubmission->order;

        if ($order->status !== 'pending_approval') {
            return redirect()
                ->route('admin.school-submissions.show', $schoolSubmission)
                ->with('error', 'Pengajuan ini sudah ditinjau sebelumnya.');
        }

        if ($order->visit_date && $order->visit_date->isBefore(today())) {
            return redirect()
                ->route('admin.school-submissions.show', $schoolSubmission)
                ->with('error', 'Pengajuan tidak dapat disetujui karena tanggal rencana kunjungan ('.$order->visit_date->format('d F Y').') sudah terlewat. Silakan tolak pengajuan ini.');
        }

        $adminNotes = $request->validated('admin_notes') ?: 'Pengajuan kunjungan sekolah disetujui. Silakan lanjutkan ke tahap pembayaran.';

        DB::transaction(function () use ($request, $schoolSubmission, $order, $adminNotes) {
            $order->update([
                'status' => 'approved',
            ]);

            $schoolSubmission->update([
                'admin_notes' => $adminNotes,
                'reviewed_by' => $request->user()->id,
                'reviewed_at' => now(),
            ]);

            ActivityLog::record(
                'school.approved',
                "Menyetujui pengajuan paket sekolah {$schoolSubmission->school_name} ({$order->order_code}, {$order->quantity} peserta)",
                $schoolSubmission
            );
        });

        $whatsApp->send(
            $schoolSubmission->pic_phone,
            "*PENGAJUAN SEKOLAH DISETUJUI — THE NICE PARK RUMPIN*\n\n"
            ."Halo *{$schoolSubmission->pic_name}* ({$schoolSubmission->school_name}),\n"
            ."Pengajuan kunjungan rombongan Anda telah *DISETUJUI*.\n\n"
            ."• Kode Pesanan: *{$order->order_code}*\n"
            ."• Tanggal Kunjungan: {$order->visit_date->format('d F Y')}\n"
            ."• Jumlah Peserta: {$order->quantity} siswa\n"
            ."• Total Biaya: *{$order->formattedTotalAmount()}*\n"
            ."• Catatan Admin: {$adminNotes}\n\n"
            .'Silakan selesaikan pembayaran online melalui tautan berikut: '.route('orders.show', $order)
        );

        return redirect()
            ->route('admin.school-submissions.show', $schoolSubmission)
            ->with('success', 'Pengajuan paket kunjungan sekolah berhasil disetujui. Pelanggan kini dapat melakukan pembayaran.');
    }

    /**
     * Tolak pengajuan paket kunjungan sekolah beserta alasan penolakan.
     */
    public function reject(ReviewSchoolSubmissionRequest $request, SchoolSubmission $schoolSubmission, FonnteWhatsAppService $whatsApp): RedirectResponse
    {
        $order = $schoolSubmission->order;

        if ($order->status !== 'pending_approval') {
            return redirect()
                ->route('admin.school-submissions.show', $schoolSubmission)
                ->with('error', 'Pengajuan ini sudah ditinjau sebelumnya.');
        }

        $adminNotes = (string) $request->validated('admin_notes');

        DB::transaction(function () use ($request, $schoolSubmission, $order, $adminNotes) {
            $order->update([
                'status' => 'rejected',
            ]);

            $schoolSubmission->update([
                'admin_notes' => $adminNotes,
                'reviewed_by' => $request->user()->id,
                'reviewed_at' => now(),
            ]);

            ActivityLog::record(
                'school.rejected',
                "Menolak pengajuan paket sekolah {$schoolSubmission->school_name} ({$order->order_code})",
                $schoolSubmission
            );
        });

        $whatsApp->send(
            $schoolSubmission->pic_phone,
            "*INFO PENGAJUAN SEKOLAH — THE NICE PARK RUMPIN*\n\n"
            ."Halo *{$schoolSubmission->pic_name}* ({$schoolSubmission->school_name}),\n"
            ."Mohon maaf, pengajuan kunjungan Anda ({$order->order_code}) belum dapat kami setujui.\n\n"
            ."• Alasan / Catatan Admin: {$adminNotes}\n\n"
            .'Anda dapat mengajukan ulang dengan jadwal atau ketentuan lain melalui website kami.'
        );

        return redirect()
            ->route('admin.school-submissions.show', $schoolSubmission)
            ->with('success', 'Pengajuan paket kunjungan sekolah telah ditolak beserta catatan penolakan.');
    }
}
