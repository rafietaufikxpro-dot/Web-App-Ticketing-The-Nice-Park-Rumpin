<x-admin-layout>
    <x-slot name="header">
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3">
            <div>
                <a href="{{ route('admin.school-submissions.index') }}" class="text-xs font-bold text-emerald-800 hover:underline">&larr; Kembali ke Daftar Pengajuan Sekolah</a>
                <h1 class="text-xl sm:text-2xl font-extrabold text-stone-900 mt-1">Peninjauan Pengajuan: {{ $schoolSubmission->school_name }}</h1>
            </div>
            <span class="inline-flex items-center self-start sm:self-auto px-3.5 py-1.5 rounded-full text-xs font-bold border {{ $schoolSubmission->order->statusBadgeClasses() }}">
                {{ $schoolSubmission->order->statusLabel() }}
            </span>
        </div>
    </x-slot>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <!-- Detail Pengajuan Sekolah -->
        <div class="lg:col-span-2 space-y-6">
            <div class="park-card p-6 sm:p-7">
                <h2 class="text-base font-extrabold text-stone-900 pb-3 border-b border-stone-200">Informasi Sekolah &amp; Rombongan</h2>
                <dl class="mt-4 grid grid-cols-1 sm:grid-cols-2 gap-4 text-sm">
                    <div>
                        <dt class="text-xs text-stone-500">Kode Pesanan</dt>
                        <dd class="font-bold text-stone-900 mt-0.5">{{ $schoolSubmission->order->order_code }}</dd>
                    </div>
                    <div>
                        <dt class="text-xs text-stone-500">Nama Sekolah / Instansi</dt>
                        <dd class="font-bold text-stone-900 mt-0.5">{{ $schoolSubmission->school_name }}</dd>
                    </div>
                    <div>
                        <dt class="text-xs text-stone-500">Penanggung Jawab (PIC)</dt>
                        <dd class="font-semibold text-stone-800 mt-0.5">{{ $schoolSubmission->pic_name }}</dd>
                    </div>
                    <div>
                        <dt class="text-xs text-stone-500">Nomor Telepon / WhatsApp PIC</dt>
                        <dd class="font-semibold text-stone-800 mt-0.5">{{ $schoolSubmission->pic_phone }}</dd>
                    </div>
                    <div>
                        <dt class="text-xs text-stone-500">Paket yang Dipilih</dt>
                        <dd class="font-bold text-stone-900 mt-0.5">{{ $schoolSubmission->order->product->name }}</dd>
                    </div>
                    <div>
                        <dt class="text-xs text-stone-500">Tanggal Rencana Kunjungan</dt>
                        <dd class="font-extrabold text-[#1f513b] mt-0.5">{{ $schoolSubmission->order->visit_date->format('d F Y') }}</dd>
                    </div>
                    <div>
                        <dt class="text-xs text-stone-500">Jumlah Peserta</dt>
                        <dd class="font-bold text-stone-900 mt-0.5">{{ $schoolSubmission->order->quantity }} Peserta</dd>
                    </div>
                    <div>
                        <dt class="text-xs text-stone-500">Total Biaya (Dihitung Server)</dt>
                        <dd class="font-extrabold text-[#1f513b] mt-0.5">{{ $schoolSubmission->order->formattedTotalAmount() }}</dd>
                    </div>
                    @if($schoolSubmission->notes)
                        <div class="sm:col-span-2">
                            <dt class="text-xs text-stone-500">Catatan Tambahan dari Sekolah</dt>
                            <dd class="mt-1 p-3.5 rounded-xl park-subtle text-stone-700">{{ $schoolSubmission->notes }}</dd>
                        </div>
                    @endif
                </dl>
            </div>

            @if($schoolSubmission->reviewed_at)
                <div class="park-card p-6 sm:p-7">
                    <h2 class="text-base font-extrabold text-stone-900 pb-3 border-b border-stone-200">Riwayat Keputusan Admin</h2>
                    <div class="mt-3 text-sm space-y-2">
                        <p>Ditinjau oleh: <strong>{{ $schoolSubmission->reviewer?->name ?? 'Administrator' }}</strong></p>
                        <p>Waktu Peninjauan: <strong>{{ $schoolSubmission->reviewed_at->format('d M Y, H:i') }} WIB</strong></p>
                        @if($schoolSubmission->admin_notes)
                            <div class="p-3.5 rounded-xl park-subtle mt-2">
                                <span class="text-xs text-stone-500 block mb-1">Catatan Admin:</span>
                                <p class="text-stone-800">{{ $schoolSubmission->admin_notes }}</p>
                            </div>
                        @endif
                    </div>
                </div>
            @endif
        </div>

        <!-- Form Keputusan Persetujuan / Penolakan -->
        <div class="space-y-6">
            @if($schoolSubmission->order->status === 'pending_approval')
                <!-- Form Setujui -->
                <div class="park-card border-emerald-700/30 p-6">
                    <h3 class="text-base font-extrabold text-[#1f513b]">Setujui Pengajuan Sekolah</h3>
                    <p class="text-xs text-stone-600 mt-1">Menyetujui pengajuan ini akan membuka akses pembayaran online Midtrans bagi pelanggan.</p>

                    <form method="POST"
                          action="{{ route('admin.school-submissions.approve', $schoolSubmission) }}"
                          class="mt-4 space-y-4"
                          data-confirm-title="Setujui Pengajuan Sekolah?"
                          data-confirm-text="Pengajuan dari {{ $schoolSubmission->school_name }} akan disetujui dan pelanggan dapat langsung melakukan pembayaran."
                          data-confirm-button="Ya, Setujui"
                          data-confirm-icon="question">
                        @csrf
                        <div>
                            <x-input-label for="approve_notes" value="Catatan Persetujuan (Opsional)" class="font-semibold text-stone-700" />
                            <textarea id="approve_notes" name="admin_notes" rows="2" class="park-input mt-1.5 block w-full text-xs" placeholder="Contoh: Jadwal tersedia, silakan lanjutkan pembayaran.">{{ old('admin_notes') }}</textarea>
                        </div>
                        <button type="submit" class="w-full park-btn-primary py-2.5">
                            Setujui Pengajuan
                        </button>
                    </form>
                </div>

                <!-- Form Tolak -->
                <div class="park-card border-red-200 p-6">
                    <h3 class="text-base font-extrabold text-red-800">Tolak Pengajuan Sekolah</h3>
                    <p class="text-xs text-stone-600 mt-1">Wajib menyertakan alasan penolakan (misalnya kuota penuh atau jadwal tidak tersedia).</p>

                    <form method="POST"
                          action="{{ route('admin.school-submissions.reject', $schoolSubmission) }}"
                          class="mt-4 space-y-4"
                          data-confirm-title="Tolak Pengajuan Sekolah?"
                          data-confirm-text="Pengajuan dari {{ $schoolSubmission->school_name }} akan ditolak beserta alasan yang Anda tuliskan."
                          data-confirm-button="Ya, Tolak Pengajuan"
                          data-confirm-icon="warning"
                          data-confirm-danger="true">
                        @csrf
                        <div>
                            <x-input-label for="reject_notes" value="Alasan Penolakan (Wajib)" class="font-semibold text-stone-700" />
                            <textarea id="reject_notes" name="admin_notes" rows="3" class="park-input mt-1.5 block w-full text-xs" placeholder="Tuliskan alasan penolakan untuk pihak sekolah..." required>{{ old('admin_notes') }}</textarea>
                            <x-input-error :messages="$errors->get('admin_notes')" class="mt-2" />
                        </div>
                        <button type="submit" class="w-full py-2.5 px-4 rounded-xl bg-red-600 hover:bg-red-700 text-white text-sm font-bold shadow-sm transition">
                            Tolak Pengajuan
                        </button>
                    </form>
                </div>
            @else
                <div class="park-card p-6 text-sm">
                    <h3 class="font-extrabold text-stone-900">Pengajuan Telah Diproses</h3>
                    <p class="text-xs text-stone-600 mt-1">Status pesanan saat ini adalah <strong>{{ $schoolSubmission->order->statusLabel() }}</strong>.</p>
                    <a href="{{ route('admin.orders.show', $schoolSubmission->order) }}" class="mt-4 inline-block text-xs font-bold text-[#1f513b] hover:underline">
                        Lihat Detail Pesanan &amp; Pembayaran &rarr;
                    </a>
                </div>
            @endif
        </div>
    </div>
</x-admin-layout>
