<x-admin-layout>
    <x-slot name="header">
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3">
            <div>
                <h1 class="text-xl sm:text-2xl font-extrabold text-stone-900">Jadwal Kedatangan Rombongan Sekolah</h1>
                <p class="text-xs text-stone-500 mt-0.5">Agenda lapangan untuk persiapan tour guide, aula berkumpul, dan konsumsi rombongan sekolah.</p>
            </div>
            <div class="flex flex-wrap gap-1.5">
                <a href="{{ route('admin.school-schedule.index', ['range' => 'today']) }}"
                   class="px-3.5 py-1.5 rounded-xl text-xs font-bold transition {{ $range === 'today' ? 'bg-[#0b3b2c] text-white' : 'bg-white border border-stone-300 text-stone-700 hover:bg-stone-50' }}">
                    Hari Ini
                </a>
                <a href="{{ route('admin.school-schedule.index', ['range' => 'week']) }}"
                   class="px-3.5 py-1.5 rounded-xl text-xs font-bold transition {{ $range === 'week' ? 'bg-[#0b3b2c] text-white' : 'bg-white border border-stone-300 text-stone-700 hover:bg-stone-50' }}">
                    7 Hari Ke Depan
                </a>
                <a href="{{ route('admin.school-schedule.index', ['range' => 'month']) }}"
                   class="px-3.5 py-1.5 rounded-xl text-xs font-bold transition {{ $range === 'month' ? 'bg-[#0b3b2c] text-white' : 'bg-white border border-stone-300 text-stone-700 hover:bg-stone-50' }}">
                    Bulan Ini
                </a>
                <a href="{{ route('admin.school-schedule.index', ['range' => 'upcoming']) }}"
                   class="px-3.5 py-1.5 rounded-xl text-xs font-bold transition {{ $range === 'upcoming' ? 'bg-[#0b3b2c] text-white' : 'bg-white border border-stone-300 text-stone-700 hover:bg-stone-50' }}">
                    Semua Mendatang
                </a>
            </div>
        </div>
    </x-slot>

    <!-- Ringkasan KPI Agenda -->
    <div class="grid grid-cols-2 lg:grid-cols-4 gap-4 mb-6">
        <div class="park-card p-5">
            <span class="text-xs font-bold uppercase text-stone-500">Total Rombongan</span>
            <div class="text-2xl sm:text-3xl font-extrabold text-stone-900 mt-1">{{ $summary['total_groups'] }}</div>
        </div>
        <div class="park-card p-5">
            <span class="text-xs font-bold uppercase text-stone-500">Total Siswa / Peserta</span>
            <div class="text-2xl sm:text-3xl font-extrabold text-[#1f513b] mt-1">{{ number_format($summary['total_students'], 0, ',', '.') }}</div>
        </div>
        <div class="park-card p-5">
            <span class="text-xs font-bold uppercase text-emerald-800">Sudah Lunas (Siap Datang)</span>
            <div class="text-2xl sm:text-3xl font-extrabold text-emerald-700 mt-1">{{ $summary['paid_groups'] }}</div>
        </div>
        <div class="park-card p-5">
            <span class="text-xs font-bold uppercase text-amber-800">Disetujui (Belum Bayar)</span>
            <div class="text-2xl sm:text-3xl font-extrabold text-[#c96a1b] mt-1">{{ $summary['unpaid_groups'] }}</div>
        </div>
    </div>

    @if($groupedByDate->isEmpty())
        <div class="park-card p-12 text-center">
            <h2 class="text-base font-extrabold text-stone-900">Belum Ada Jadwal Rombongan Sekolah</h2>
            <p class="text-xs sm:text-sm text-stone-500 mt-1">Tidak ada kunjungan rombongan sekolah yang disetujui/lunas pada rentang waktu yang dipilih.</p>
            <a href="{{ route('admin.school-submissions.index') }}" class="mt-5 inline-flex park-btn-secondary py-2 px-4 text-xs">
                Lihat Daftar Pengajuan Sekolah &rarr;
            </a>
        </div>
    @else
        <div class="space-y-6">
            @foreach($groupedByDate as $dateKey => $dayOrders)
                @php
                    $carbonDate = \Illuminate\Support\Carbon::parse($dateKey);
                    $isToday = $carbonDate->isToday();
                @endphp
                <div class="park-card overflow-hidden">
                    <div class="px-5 py-3.5 border-b border-stone-200 flex items-center justify-between {{ $isToday ? 'bg-emerald-900 text-white' : 'bg-stone-50 text-stone-900' }}">
                        <div class="flex items-center gap-2.5">
                            <span class="font-extrabold text-sm sm:text-base">{{ $carbonDate->translatedFormat('l, d F Y') }}</span>
                            @if($isToday)
                                <span class="px-2.5 py-0.5 rounded-full text-[10px] font-extrabold bg-amber-400 text-[#0b3b2c]">HARI INI</span>
                            @endif
                        </div>
                        <span class="text-xs font-bold {{ $isToday ? 'text-emerald-100' : 'text-stone-600' }}">
                            {{ $dayOrders->count() }} Rombongan &bull; {{ number_format($dayOrders->sum('quantity'), 0, ',', '.') }} Peserta
                        </span>
                    </div>

                    <div class="divide-y divide-stone-200">
                        @foreach($dayOrders as $order)
                            @php
                                $sub = $order->schoolSubmission;
                                $waDigits = preg_replace('/\D+/', '', (string) $sub->pic_phone) ?: '';
                                if (str_starts_with($waDigits, '0')) {
                                    $waDigits = '62'.substr($waDigits, 1);
                                } elseif (str_starts_with($waDigits, '8')) {
                                    $waDigits = '62'.$waDigits;
                                }
                                $waText = rawurlencode("Halo {$sub->pic_name} ({$sub->school_name}), kami dari tim Wisata The Nice Park Rumpin ingin mengonfirmasi persiapan kunjungan rombongan Anda pada {$order->visit_date->format('d F Y')} ({$order->quantity} peserta).");
                            @endphp
                            <div class="p-5 flex flex-col lg:flex-row lg:items-center justify-between gap-4 hover:bg-stone-50/70 transition">
                                <div class="space-y-1.5 min-w-0">
                                    <div class="flex items-center gap-2 flex-wrap">
                                        <h3 class="font-extrabold text-stone-900 text-base">{{ $sub->school_name }}</h3>
                                        <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-[11px] font-bold border {{ $order->statusBadgeClasses() }}">
                                            {{ $order->statusLabel() }}
                                        </span>
                                    </div>
                                    <div class="text-xs text-stone-600 flex flex-wrap gap-x-3 gap-y-1">
                                        <span>Paket: <strong class="text-stone-900">{{ $order->product->name }}</strong></span>
                                        <span>&bull;</span>
                                        <span>Jumlah: <strong class="text-[#1f513b]">{{ $order->quantity }} Siswa</strong></span>
                                        <span>&bull;</span>
                                        <span>PIC: <strong class="text-stone-900">{{ $sub->pic_name }}</strong> ({{ $sub->pic_phone }})</span>
                                    </div>
                                    @if($sub->notes)
                                        <p class="text-xs text-amber-900 bg-amber-50 border border-amber-200/80 rounded-lg px-3 py-1.5 inline-block mt-1">
                                            Catatan Sekolah: {{ $sub->notes }}
                                        </p>
                                    @endif
                                </div>

                                <div class="flex flex-wrap items-center gap-2 shrink-0">
                                    @if($waDigits !== '')
                                        <a href="https://wa.me/{{ $waDigits }}?text={{ $waText }}"
                                           target="_blank"
                                           rel="noopener"
                                           class="inline-flex items-center gap-1.5 px-3.5 py-2 rounded-xl bg-[#25D366] hover:bg-[#1ebe5d] text-white text-xs font-bold shadow-xs transition">
                                            Chat WA PIC
                                        </a>
                                    @endif
                                    <a href="{{ route('admin.school-submissions.show', $sub) }}" class="park-btn-secondary py-2 px-3.5 text-xs">
                                        Detail &rarr;
                                    </a>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
            @endforeach
        </div>
    @endif
</x-admin-layout>
