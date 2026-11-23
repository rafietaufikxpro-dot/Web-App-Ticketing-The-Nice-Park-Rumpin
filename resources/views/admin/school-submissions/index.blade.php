<x-admin-layout>
    <x-slot name="header">
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3">
            <div>
                <h1 class="text-xl sm:text-2xl font-extrabold text-stone-900">Daftar Pengajuan Paket Kunjungan Sekolah</h1>
                <p class="text-xs text-stone-500 mt-0.5">Tinjau, setujui, atau tolak pengajuan kunjungan rombongan sekolah sebelum pelanggan melakukan pembayaran.</p>
            </div>
            <div class="flex flex-wrap gap-1.5">
                <a href="{{ route('admin.school-submissions.index') }}"
                   class="px-3.5 py-1.5 rounded-xl text-xs font-bold transition {{ !$statusFilter ? 'bg-[#1f513b] text-white' : 'bg-white border border-stone-300 text-stone-700 hover:bg-stone-50' }}">
                    Semua
                </a>
                <a href="{{ route('admin.school-submissions.index', ['status' => 'pending_approval']) }}"
                   class="px-3.5 py-1.5 rounded-xl text-xs font-bold transition {{ $statusFilter === 'pending_approval' ? 'bg-[#c96a1b] text-white' : 'bg-white border border-stone-300 text-stone-700 hover:bg-stone-50' }}">
                    Menunggu Persetujuan
                </a>
                <a href="{{ route('admin.school-submissions.index', ['status' => 'approved']) }}"
                   class="px-3.5 py-1.5 rounded-xl text-xs font-bold transition {{ $statusFilter === 'approved' ? 'bg-sky-700 text-white' : 'bg-white border border-stone-300 text-stone-700 hover:bg-stone-50' }}">
                    Disetujui
                </a>
                <a href="{{ route('admin.school-submissions.index', ['status' => 'rejected']) }}"
                   class="px-3.5 py-1.5 rounded-xl text-xs font-bold transition {{ $statusFilter === 'rejected' ? 'bg-red-600 text-white' : 'bg-white border border-stone-300 text-stone-700 hover:bg-stone-50' }}">
                    Ditolak
                </a>
            </div>
        </div>
    </x-slot>

    <div class="park-card overflow-hidden">
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-stone-200 text-sm">
                <thead class="bg-stone-50 text-xs uppercase text-stone-500 font-bold">
                    <tr>
                        <th class="px-5 py-4 text-left">Kode Pesanan</th>
                        <th class="px-5 py-4 text-left">Nama Sekolah &amp; PIC</th>
                        <th class="px-5 py-4 text-left">Paket Sekolah</th>
                        <th class="px-5 py-4 text-left">Tgl Kunjungan</th>
                        <th class="px-5 py-4 text-left">Peserta</th>
                        <th class="px-5 py-4 text-left">Total Biaya</th>
                        <th class="px-5 py-4 text-left">Status</th>
                        <th class="px-5 py-4 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-stone-200/80">
                    @forelse($submissions as $submission)
                        <tr class="hover:bg-stone-50/70 transition">
                            <td class="px-5 py-4 whitespace-nowrap">
                                <span class="font-bold text-stone-900">{{ $submission->order->order_code }}</span>
                                <span class="block text-xs text-stone-500">{{ $submission->created_at->format('d M Y, H:i') }}</span>
                            </td>
                            <td class="px-5 py-4">
                                <div class="font-bold text-stone-900">{{ $submission->school_name }}</div>
                                <div class="text-xs text-stone-600">PIC: {{ $submission->pic_name }} ({{ $submission->pic_phone }})</div>
                            </td>
                            <td class="px-5 py-4 font-semibold text-stone-800">
                                {{ $submission->order->product->name }}
                            </td>
                            <td class="px-5 py-4 whitespace-nowrap font-semibold text-stone-800">
                                {{ $submission->order->visit_date->format('d M Y') }}
                            </td>
                            <td class="px-5 py-4 whitespace-nowrap text-stone-700 font-medium">
                                {{ $submission->order->quantity }} Peserta
                            </td>
                            <td class="px-5 py-4 whitespace-nowrap font-extrabold text-[#1f513b]">
                                {{ $submission->order->formattedTotalAmount() }}
                            </td>
                            <td class="px-5 py-4 whitespace-nowrap">
                                <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-bold border {{ $submission->order->statusBadgeClasses() }}">
                                    {{ $submission->order->statusLabel() }}
                                </span>
                            </td>
                            <td class="px-5 py-4 whitespace-nowrap text-right">
                                <a href="{{ route('admin.school-submissions.show', $submission) }}" class="park-btn-primary py-1.5 px-3.5 text-xs">
                                    Tinjau &rarr;
                                </a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="8" class="px-5 py-10 text-center text-stone-500">Belum ada pengajuan paket kunjungan sekolah.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if($submissions->hasPages())
            <div class="px-6 py-4 border-t border-stone-200 bg-stone-50/50">
                {{ $submissions->links() }}
            </div>
        @endif
    </div>
</x-admin-layout>
