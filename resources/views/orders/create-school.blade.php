<x-app-layout>
    <x-slot name="header">
        <div class="max-w-3xl mx-auto">
            <a href="{{ route('catalog.show', $product) }}" class="text-xs font-bold text-emerald-800 hover:underline">&larr; Kembali ke Detail Paket</a>
            <h1 class="text-xl sm:text-2xl font-extrabold text-stone-900 mt-1">Form Pengajuan Paket Kunjungan Sekolah</h1>
        </div>
    </x-slot>

    <div class="max-w-3xl mx-auto px-4 sm:px-6 lg:px-8 py-8"
         x-data="{
            unitPrice: {{ (float) $product->price }},
            quantity: {{ (int) old('quantity', $product->min_participants) }},
            formatRupiah(num) {
                return 'Rp ' + new Intl.NumberFormat('id-ID').format(num);
            }
         }">
        <div class="park-card overflow-hidden">
            <!-- Ringkasan Paket Sekolah -->
            <div class="p-6 sm:p-7 bg-amber-50 border-b border-amber-200/80 flex flex-col sm:flex-row sm:items-center justify-between gap-4">
                <div class="flex items-center gap-4">
                    <img src="{{ $product->imageUrl() }}" alt="{{ $product->name }}" class="w-16 h-20 rounded-xl object-cover border border-amber-200 shadow-sm shrink-0">
                    <div>
                        <span class="inline-block px-3 py-1 rounded-full text-xs font-bold bg-amber-200/70 text-amber-950 mb-1">
                            {{ $product->typeLabel() }}
                        </span>
                        <h2 class="text-lg font-extrabold text-stone-900">{{ $product->name }}</h2>
                        <p class="text-xs text-stone-600 mt-0.5">Minimal peserta: {{ $product->min_participants }} siswa/peserta</p>
                    </div>
                </div>
                <div class="sm:text-right">
                    <span class="text-xs text-stone-500 font-medium block">Harga per Peserta</span>
                    <span class="text-2xl font-extrabold text-[#c96a1b]">{{ $product->formattedPrice() }}</span>
                </div>
            </div>

            <form method="POST" action="{{ route('orders.store-school', $product) }}" class="p-6 sm:p-8 space-y-6">
                @csrf

                <div class="p-4 rounded-xl bg-amber-50/70 border border-amber-200 text-xs sm:text-sm text-amber-950">
                    <strong>Informasi Persetujuan Admin:</strong> Setelah formulir ini dikirim, pengajuan Anda akan berstatus <em>Menunggu Persetujuan Admin</em>. Pembayaran online via Midtrans baru dapat dilakukan setelah pengajuan disetujui oleh Admin.
                </div>

                <div>
                    <x-input-label for="school_name" value="Nama Sekolah / Instansi Pendidikan" class="font-semibold text-stone-700" />
                    <x-text-input id="school_name" name="school_name" type="text"
                                  class="mt-1.5 block w-full"
                                  :value="old('school_name')"
                                  placeholder="Contoh: SDN 01 Rumpin Bogor"
                                  required />
                    <x-input-error :messages="$errors->get('school_name')" class="mt-2" />
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <x-input-label for="pic_name" value="Nama Penanggung Jawab (PIC)" class="font-semibold text-stone-700" />
                        <x-text-input id="pic_name" name="pic_name" type="text"
                                      class="mt-1.5 block w-full"
                                      :value="old('pic_name', auth()->user()->name)"
                                      placeholder="Nama guru / koordinator rombongan"
                                      required />
                        <x-input-error :messages="$errors->get('pic_name')" class="mt-2" />
                    </div>

                    <div>
                        <x-input-label for="pic_phone" value="Nomor Telepon / WhatsApp PIC" class="font-semibold text-stone-700" />
                        <x-text-input id="pic_phone" name="pic_phone" type="text"
                                      class="mt-1.5 block w-full"
                                      :value="old('pic_phone', auth()->user()->phone)"
                                      placeholder="0812xxxxxxxx"
                                      required />
                        <x-input-error :messages="$errors->get('pic_phone')" class="mt-2" />
                    </div>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <x-input-label for="visit_date" value="Tanggal Rencana Kunjungan" class="font-semibold text-stone-700" />
                        <x-text-input id="visit_date" name="visit_date" type="date"
                                      class="mt-1.5 block w-full"
                                      :value="old('visit_date', now()->addDays(3)->format('Y-m-d'))"
                                      min="{{ now()->addDays(3)->format('Y-m-d') }}"
                                      required />
                        <p class="text-xs text-stone-500 mt-1">Minimal H-3 (3 hari sebelum tanggal kunjungan).</p>
                        <x-input-error :messages="$errors->get('visit_date')" class="mt-2" />
                    </div>

                    <div>
                        <x-input-label for="quantity" value="Jumlah Peserta (Siswa)" class="font-semibold text-stone-700" />
                        <x-text-input id="quantity" name="quantity" type="number"
                                      x-model.number="quantity"
                                      min="{{ $product->min_participants }}"
                                      max="1000"
                                      class="mt-1.5 block w-full"
                                      required />
                        <p class="text-xs text-stone-500 mt-1">Minimal {{ $product->min_participants }} peserta.</p>
                        <x-input-error :messages="$errors->get('quantity')" class="mt-2" />
                    </div>
                </div>

                <div>
                    <x-input-label for="notes" value="Catatan Tambahan Sekolah (Opsional)" class="font-semibold text-stone-700" />
                    <textarea id="notes" name="notes" rows="3"
                              class="park-input mt-1.5 block w-full"
                              placeholder="Contoh: Jumlah guru pendamping, kebutuhan aula, atau jadwal kedatangan bus">{{ old('notes') }}</textarea>
                    <x-input-error :messages="$errors->get('notes')" class="mt-2" />
                </div>

                <!-- Estimasi Biaya Server -->
                <div class="p-5 rounded-xl park-subtle space-y-2.5">
                    <div class="flex justify-between text-sm text-stone-600">
                        <span>Harga Paket per Peserta</span>
                        <span class="font-semibold text-stone-800">{{ $product->formattedPrice() }}</span>
                    </div>
                    <div class="flex justify-between text-sm text-stone-600">
                        <span>Jumlah Peserta</span>
                        <span class="font-semibold text-stone-800" x-text="(quantity || 0) + ' Peserta'"></span>
                    </div>
                    <div class="pt-3 border-t border-stone-200 flex justify-between items-center">
                        <span class="font-bold text-stone-900">Estimasi Total Biaya Kunjungan</span>
                        <span class="text-2xl font-extrabold text-[#c96a1b]" x-text="formatRupiah((quantity || 0) * unitPrice)"></span>
                    </div>
                    <p class="text-[11px] text-stone-500">
                        *Total biaya resmi dihitung secara otomatis oleh server berdasarkan harga paket di database.
                    </p>
                </div>

                <div class="flex flex-col-reverse sm:flex-row items-center justify-end gap-3 pt-4 border-t border-stone-200">
                    <a href="{{ route('catalog.show', $product) }}" class="w-full sm:w-auto park-btn-secondary">
                        Batal
                    </a>
                    <button type="submit" class="w-full sm:w-auto park-btn-warm py-3 px-6">
                        Kirim Pengajuan Paket Sekolah &rarr;
                    </button>
                </div>
            </form>
        </div>
    </div>
</x-app-layout>
