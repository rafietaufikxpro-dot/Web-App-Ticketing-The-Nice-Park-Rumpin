<x-admin-layout>
    <x-slot name="header">
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3">
            <div>
                <h1 class="text-xl sm:text-2xl font-extrabold text-slate-900">Log Aktivitas Karyawan (Audit Trail)</h1>
                <p class="text-xs text-slate-500 mt-0.5">Rekam jejak seluruh aktivitas Check-In E-Ticket, persetujuan sekolah, perubahan produk, promo diskon, dan manajemen staf.</p>
            </div>
            <div class="flex flex-wrap gap-1.5">
                <a href="{{ route('admin.activity-logs.index') }}"
                   class="px-3 py-1.5 rounded-xl text-xs font-bold transition {{ $actionFilter === '' ? 'bg-[#0f5132] text-white' : 'bg-white border border-slate-300 text-slate-700' }}">
                    Semua
                </a>
                <a href="{{ route('admin.activity-logs.index', ['action' => 'ticket']) }}"
                   class="px-3 py-1.5 rounded-xl text-xs font-bold transition {{ $actionFilter === 'ticket' ? 'bg-sky-700 text-white' : 'bg-white border border-slate-300 text-slate-700' }}">
                    Check-In Loket
                </a>
                <a href="{{ route('admin.activity-logs.index', ['action' => 'pos']) }}"
                   class="px-3 py-1.5 rounded-xl text-xs font-bold transition {{ $actionFilter === 'pos' ? 'bg-teal-700 text-white' : 'bg-white border border-slate-300 text-slate-700' }}">
                    Kasir POS
                </a>
                <a href="{{ route('admin.activity-logs.index', ['action' => 'school']) }}"
                   class="px-3 py-1.5 rounded-xl text-xs font-bold transition {{ $actionFilter === 'school' ? 'bg-amber-600 text-white' : 'bg-white border border-slate-300 text-slate-700' }}">
                    Review Sekolah
                </a>
                <a href="{{ route('admin.activity-logs.index', ['action' => 'product']) }}"
                   class="px-3 py-1.5 rounded-xl text-xs font-bold transition {{ $actionFilter === 'product' ? 'bg-emerald-700 text-white' : 'bg-white border border-slate-300 text-slate-700' }}">
                    Produk
                </a>
                <a href="{{ route('admin.activity-logs.index', ['action' => 'discount']) }}"
                   class="px-3 py-1.5 rounded-xl text-xs font-bold transition {{ $actionFilter === 'discount' ? 'bg-rose-600 text-white' : 'bg-white border border-slate-300 text-slate-700' }}">
                    Promo &amp; Diskon
                </a>
                <a href="{{ route('admin.activity-logs.index', ['action' => 'staff']) }}"
                   class="px-3 py-1.5 rounded-xl text-xs font-bold transition {{ $actionFilter === 'staff' ? 'bg-slate-800 text-white' : 'bg-white border border-slate-300 text-slate-700' }}">
                    Karyawan
                </a>
            </div>
        </div>
    </x-slot>

    <div class="park-card overflow-hidden">
        @if($logs->isEmpty())
            <div class="p-10 text-center text-sm text-slate-500">
                Belum ada catatan aktivitas karyawan yang terekam.
            </div>
        @else
            <!-- Mobile & Tablet Card View -->
            <div class="lg:hidden divide-y divide-slate-200">
                @foreach($logs as $log)
                    <div class="p-4 space-y-2 text-xs">
                        <div class="flex items-center justify-between gap-2">
                            <span class="inline-flex px-2 py-0.5 rounded-lg font-mono font-bold bg-slate-100 text-slate-800 border border-slate-200">
                                {{ $log->action }}
                            </span>
                            <span class="text-slate-500">{{ $log->created_at->format('d M Y, H:i') }} WIB</span>
                        </div>
                        <div class="font-semibold text-slate-900 text-sm">{{ $log->description }}</div>
                        <div class="text-slate-600">
                            Pelaku:
                            @if($log->user)
                                <strong class="text-slate-800">{{ $log->user->name }}</strong> ({{ $log->user->roleLabel() }})
                            @else
                                <span class="text-slate-400">Sistem</span>
                            @endif
                        </div>
                    </div>
                @endforeach
            </div>

            <!-- Desktop Table View -->
            <div class="hidden lg:block overflow-x-auto">
                <table class="min-w-full divide-y divide-slate-200 text-sm">
                    <thead class="bg-slate-50 text-xs uppercase text-slate-500 font-bold">
                        <tr>
                            <th class="px-4 py-3.5 text-left">Waktu</th>
                            <th class="px-4 py-3.5 text-left">Karyawan / Pelaku</th>
                            <th class="px-4 py-3.5 text-left">Kategori Aksi</th>
                            <th class="px-4 py-3.5 text-left">Rincian Aktivitas</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-200/80">
                        @foreach($logs as $log)
                            <tr class="hover:bg-slate-50">
                                <td class="px-4 py-3.5 whitespace-nowrap text-xs text-slate-600 font-medium">
                                    {{ $log->created_at->format('d M Y, H:i:s') }} WIB
                                </td>
                                <td class="px-4 py-3.5 whitespace-nowrap">
                                    @if($log->user)
                                        <div class="font-bold text-slate-900">{{ $log->user->name }}</div>
                                        <div class="text-xs text-emerald-800 font-semibold">{{ $log->user->roleLabel() }}</div>
                                    @else
                                        <span class="text-xs text-slate-400">Sistem</span>
                                    @endif
                                </td>
                                <td class="px-4 py-3.5 whitespace-nowrap">
                                    <span class="inline-flex px-2.5 py-0.5 rounded-lg text-xs font-mono font-bold bg-slate-100 text-slate-800 border border-slate-200">
                                        {{ $log->action }}
                                    </span>
                                </td>
                                <td class="px-4 py-3.5 text-slate-800">
                                    {{ $log->description }}
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            @if($logs->hasPages())
                <div class="px-6 py-4 border-t border-slate-200 bg-slate-50/50">
                    {{ $logs->links() }}
                </div>
            @endif
        @endif
    </div>
</x-admin-layout>
