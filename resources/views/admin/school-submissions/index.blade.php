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
        <!-- Mobile & Tablet Card View -->
        <div class="lg:hidden divide-y divide-stone-200">
            @forelse($submissions as $submission)
                <div class="p-4 space-y-3">
                    <div class="flex items-start justify-between gap-2">
                        <div class="min-w-0">
                            <h3 class="font-bold text-stone-900 text-sm">{{ $submission->school_name }}</h3>
                            <p class="text-xs text-stone-500">PIC: {{ $submission->pic_name }} ({{ $submission->pic_phone }})</p>
                        </div>
                        <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-[11px] font-bold border shrink-0 {{ $submission->order->statusBadgeClasses() }}">
                            {{ $submission->order->statusLabel() }}
                        </span>
                    </div>

                    <div class="p-3 rounded-xl bg-stone-50 border border-stone-200/80 text-xs space-y-1">
                        <div class="font-bold text-stone-800">{{ $submission->order->product->name }}</div>
                        <div class="text-stone-600">
                            Kode: <strong>{{ $submission->order->order_code }}</strong> &bull;
                            Kunjungan: <strong>{{ $submission->order->visit_date->format('d M Y') }}</strong>
                        </div>
                        <div class="flex items-center justify-between pt-1 border-t border-stone-200/70">
                            <span class="text-stone-700 font-semibold">{{ $submission->order->quantity }} Peserta</span>
                            <span class="font-extrabold text-[#1f513b] text-sm">{{ $submission->order->formattedTotalAmount() }}</span>
                        </div>
                    </div>

                    <a href="{{ route('admin.school-submissions.show', $submission) }}" class="block w-full text-center park-btn-primary py-2 px-4 text-xs">
                        Tinjau Pengajuan &rarr;
                    </a>
                </div>
            @empty
                <div class="p-8 text-center text-sm text-stone-500">Belum ada pengajuan paket kunjungan sekolah.</div>
            @endforelse
        </div>

        <!-- Desktop Table View -->
        <div class="hidden lg:block overflow-x-auto">
            <table class="min-w-full divide-y divide-stone-200 text-sm">
                <thead class="bg-stone-50 text-xs uppercase text-stone-500 font-bold">
                    <tr>
                        <th class="px-4 py-3.5 text-left">Kode Pesanan</th>
                        <th class="px-4 py-3.5 text-left">Nama Sekolah &amp; PIC</th>
                        <th class="px-4 py-3.5 text-left">Paket Sekolah</th>
                        <th class="px-4 py-3.5 text-left">Tgl Kunjungan</th>
                        <th class="px-4 py-3.5 text-left">Peserta</th>
                        <th class="px-4 py-3.5 text-left">Total Biaya</th>
                        <th class="px-4 py-3.5 text-left">Status</th>
                        <th class="px-4 py-3.5 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-stone-200/80">
                    @forelse($submissions as $submission)
                        <tr class="hover:bg-stone-50/70 transition">
                            <td class="px-4 py-3.5 whitespace-nowrap">
                                <span class="font-bold text-stone-900">{{ $submission->order->order_code }}</span>
                                <span class="block text-xs text-stone-500">{{ $submission->created_at->format('d M Y, H:i') }}</span>
                            </td>
                            <td class="px-4 py-3.5">
                                <div class="font-bold text-stone-900">{{ $submission->school_name }}</div>
                                <div class="text-xs text-stone-600">PIC: {{ $submission->pic_name }} ({{ $submission->pic_phone }})</div>
                            </td>
                            <td class="px-4 py-3.5 font-semibold text-stone-800">
                                {{ $submission->order->product->name }}
                            </td>
                            <td class="px-4 py-3.5 whitespace-nowrap font-semibold text-stone-800 text-xs">
                                {{ $submission->order->visit_date->format('d M Y') }}
                            </td>
                            <td class="px-4 py-3.5 whitespace-nowrap text-stone-700 font-medium text-xs">
                                {{ $submission->order->quantity }} Peserta
                            </td>
                            <td class="px-4 py-3.5 whitespace-nowrap font-extrabold text-[#1f513b]">
                                {{ $submission->order->formattedTotalAmount() }}
                            </td>
                            <td class="px-4 py-3.5 whitespace-nowrap">
                                <span class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-bold border {{ $submission->order->statusBadgeClasses() }}">
                                    {{ $submission->order->statusLabel() }}
                                </span>
                            </td>
                            <td class="px-4 py-3.5 whitespace-nowrap text-right">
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
