<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\ReviewSchoolSubmissionRequest;
use App\Models\SchoolSubmission;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class SchoolSubmissionController extends Controller
{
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
    public function approve(ReviewSchoolSubmissionRequest $request, SchoolSubmission $schoolSubmission): RedirectResponse
    {
        $order = $schoolSubmission->order;

        if ($order->status !== 'pending_approval') {
            return redirect()
                ->route('admin.school-submissions.show', $schoolSubmission)
                ->with('error', 'Pengajuan ini sudah ditinjau sebelumnya.');
        }

        DB::transaction(function () use ($request, $schoolSubmission, $order) {
            $order->update([
                'status' => 'approved',
            ]);

            $schoolSubmission->update([
                'admin_notes' => $request->validated('admin_notes') ?: 'Pengajuan kunjungan sekolah disetujui. Silakan lanjutkan ke tahap pembayaran.',
                'reviewed_by' => $request->user()->id,
                'reviewed_at' => now(),
            ]);
        });

        return redirect()
            ->route('admin.school-submissions.show', $schoolSubmission)
            ->with('success', 'Pengajuan paket kunjungan sekolah berhasil disetujui. Pelanggan kini dapat melakukan pembayaran.');
    }

    /**
     * Tolak pengajuan paket kunjungan sekolah beserta alasan penolakan.
     */
    public function reject(ReviewSchoolSubmissionRequest $request, SchoolSubmission $schoolSubmission): RedirectResponse
    {
        $order = $schoolSubmission->order;

        if ($order->status !== 'pending_approval') {
            return redirect()
                ->route('admin.school-submissions.show', $schoolSubmission)
                ->with('error', 'Pengajuan ini sudah ditinjau sebelumnya.');
        }

        DB::transaction(function () use ($request, $schoolSubmission, $order) {
            $order->update([
                'status' => 'rejected',
            ]);

            $schoolSubmission->update([
                'admin_notes' => $request->validated('admin_notes'),
                'reviewed_by' => $request->user()->id,
                'reviewed_at' => now(),
            ]);
        });

        return redirect()
            ->route('admin.school-submissions.show', $schoolSubmission)
            ->with('success', 'Pengajuan paket kunjungan sekolah telah ditolak beserta catatan penolakan.');
    }
}
