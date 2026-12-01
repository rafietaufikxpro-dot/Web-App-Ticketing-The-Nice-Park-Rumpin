<x-admin-layout>
    <x-slot name="header">
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3">
            <div>
                <h1 class="text-xl sm:text-2xl font-extrabold text-slate-900">Manajemen Akun Karyawan &amp; Staf</h1>
                <p class="text-xs text-slate-500 mt-0.5">Kelola akun Administrator, Staf Marketing (peninjau rombongan sekolah), dan Petugas Loket (validasi check-in tiket).</p>
            </div>
            <a href="{{ route('admin.staff.create') }}" class="park-btn-primary py-2 px-4 text-xs sm:text-sm self-start sm:self-auto">
                + Tambah Karyawan
            </a>
        </div>
    </x-slot>

    <div class="park-card overflow-hidden">
        <!-- Mobile & Tablet Card View -->
        <div class="lg:hidden divide-y divide-slate-200">
            @foreach($staffMembers as $member)
                @php
                    $roleBadge = match($member->role) {
                        'admin' => 'bg-emerald-900 text-white',
                        'staf_marketing' => 'bg-amber-100 text-amber-900 border border-amber-200',
                        'petugas_loket' => 'bg-sky-100 text-sky-900 border border-sky-200',
                        default => 'bg-slate-100 text-slate-700',
                    };
                @endphp
                <div class="p-4 space-y-3">
                    <div class="flex items-start justify-between gap-2">
                        <div class="min-w-0">
                            <h3 class="font-bold text-slate-900 text-sm">{{ $member->name }}</h3>
                            <p class="text-xs text-slate-500 truncate">{{ $member->email }} &bull; {{ $member->phone ?? '-' }}</p>
                        </div>
                        @if($member->is_active)
                            <span class="inline-flex items-center px-2 py-0.5 rounded-full text-[11px] font-bold bg-emerald-100 text-emerald-800 shrink-0">Aktif</span>
                        @else
                            <span class="inline-flex items-center px-2 py-0.5 rounded-full text-[11px] font-bold bg-red-100 text-red-800 shrink-0">Nonaktif</span>
                        @endif
                    </div>

                    <div class="flex items-center justify-between gap-2 p-3 rounded-xl bg-slate-50 border border-slate-200/80 text-xs">
                        <span class="inline-flex items-center px-2.5 py-1 rounded-full text-[11px] font-bold {{ $roleBadge }}">
                            {{ $member->roleLabel() }}
                        </span>
                        <div class="text-slate-600">
                            Check-In: <strong class="text-slate-900">{{ $member->checked_in_tickets_count }}</strong> &bull;
                            Review: <strong class="text-slate-900">{{ $member->reviewed_submissions_count }}</strong>
                        </div>
                    </div>

                    <div class="flex items-center gap-2 pt-1">
                        <a href="{{ route('admin.staff.edit', $member) }}" class="flex-1 text-center park-btn-secondary py-2 px-3 text-xs">
                            Ubah Data
                        </a>
                        @if($member->id !== auth()->id())
                            <form method="POST"
                                  action="{{ route('admin.staff.destroy', $member) }}"
                                  class="flex-1"
                                  data-confirm-title="Hapus Akun Karyawan?"
                                  data-confirm-text="Akun '{{ $member->name }}' ({{ $member->roleLabel() }}) akan dihapus dari sistem."
                                  data-confirm-button="Ya, Hapus"
                                  data-confirm-icon="warning"
                                  data-confirm-danger="true">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="w-full py-2 px-3 rounded-xl bg-red-50 border border-red-200 text-red-700 hover:bg-red-600 hover:text-white text-xs font-bold transition">
                                    Hapus
                                </button>
                            </form>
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
                        <th class="px-4 py-3.5 text-left">Nama &amp; Kontak</th>
                        <th class="px-4 py-3.5 text-left">Jabatan / Peran</th>
                        <th class="px-4 py-3.5 text-left">Status Akun</th>
                        <th class="px-4 py-3.5 text-left">Kinerja (Check-In / Review)</th>
                        <th class="px-4 py-3.5 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-200/80">
                    @foreach($staffMembers as $member)
                        <tr class="hover:bg-slate-50">
                            <td class="px-4 py-3.5">
                                <div class="font-bold text-slate-900">{{ $member->name }}</div>
                                <div class="text-xs text-slate-500">{{ $member->email }} &bull; {{ $member->phone ?? '-' }}</div>
                            </td>
                            <td class="px-4 py-3.5 whitespace-nowrap">
                                @php
                                    $roleBadge = match($member->role) {
                                        'admin' => 'bg-emerald-900 text-white',
                                        'staf_marketing' => 'bg-amber-100 text-amber-900 border border-amber-200',
                                        'petugas_loket' => 'bg-sky-100 text-sky-900 border border-sky-200',
                                        default => 'bg-slate-100 text-slate-700',
                                    };
                                @endphp
                                <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-bold {{ $roleBadge }}">
                                    {{ $member->roleLabel() }}
                                </span>
                            </td>
                            <td class="px-4 py-3.5 whitespace-nowrap">
                                @if($member->is_active)
                                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-bold bg-emerald-100 text-emerald-800">Aktif</span>
                                @else
                                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-bold bg-red-100 text-red-800">Nonaktif</span>
                                @endif
                            </td>
                            <td class="px-4 py-3.5 whitespace-nowrap text-xs text-slate-600">
                                <span>Check-In Loket: <strong class="text-slate-900">{{ $member->checked_in_tickets_count }}</strong></span>
                                <span class="mx-1.5">&bull;</span>
                                <span>Review Sekolah: <strong class="text-slate-900">{{ $member->reviewed_submissions_count }}</strong></span>
                            </td>
                            <td class="px-4 py-3.5 whitespace-nowrap text-right space-x-1.5">
                                <a href="{{ route('admin.staff.edit', $member) }}" class="park-btn-secondary py-1.5 px-3 text-xs">
                                    Ubah
                                </a>
                                @if($member->id !== auth()->id())
                                    <form method="POST"
                                          action="{{ route('admin.staff.destroy', $member) }}"
                                          class="inline"
                                          data-confirm-title="Hapus Akun Karyawan?"
                                          data-confirm-text="Akun '{{ $member->name }}' ({{ $member->roleLabel() }}) akan dihapus dari sistem."
                                          data-confirm-button="Ya, Hapus"
                                          data-confirm-icon="warning"
                                          data-confirm-danger="true">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="inline-flex items-center px-3 py-1.5 rounded-xl bg-red-50 border border-red-200 text-red-700 hover:bg-red-600 hover:text-white text-xs font-bold transition">
                                            Hapus
                                        </button>
                                    </form>
                                @endif
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        @if($staffMembers->hasPages())
            <div class="px-6 py-4 border-t border-slate-200 bg-slate-50/50">
                {{ $staffMembers->links() }}
            </div>
        @endif
    </div>
</x-admin-layout>
