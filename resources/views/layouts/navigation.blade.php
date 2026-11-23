<!-- Top Utility Strip (Ala Taman Safari & Ancol) -->
<div class="bg-[#0b2e22] text-emerald-100 text-xs hidden sm:block">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 h-9 flex items-center justify-between">
        <div class="flex items-center gap-5">
            <span>Buka Setiap Hari: <strong class="text-white">08.00 – 17.00 WIB</strong></span>
            <span class="text-emerald-600">|</span>
            <span>Kec. Rumpin, Kabupaten Bogor</span>
        </div>
        <div class="flex items-center gap-5">
            <span>Info Reservasi: <strong class="text-amber-300">0817-8060-40</strong></span>
            <a href="https://www.instagram.com/theniceparkrumpin/" target="_blank" rel="noopener" class="hover:text-amber-300 transition font-semibold">
                IG @theniceparkrumpin
            </a>
        </div>
    </div>
</div>

<!-- Main Navbar -->
<nav x-data="{ open: false }" class="bg-white border-b border-slate-200 sticky top-0 z-40 shadow-sm">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex justify-between h-16">
            <div class="flex items-center">
                <!-- Brand -->
                <a href="{{ route('catalog.index') }}" class="flex items-center gap-3 shrink-0">
                    <img src="{{ asset('images/logo/logo.jpg') }}"
                         alt="Logo The Nice Park Rumpin"
                         class="w-10 h-10 rounded-xl object-cover border border-slate-200 shadow-sm">
                    <div class="leading-tight">
                        <span class="block font-extrabold text-slate-900 text-base tracking-tight">The Nice Park</span>
                        <span class="block text-[11px] text-emerald-800 font-bold uppercase tracking-wider">Rumpin &bull; Bogor</span>
                    </div>
                </a>

                <!-- Main Links -->
                <div class="hidden lg:flex items-center gap-6 ms-10 text-sm font-semibold text-slate-700">
                    <a href="{{ route('catalog.index') }}" class="hover:text-[#0f5132] transition {{ request()->routeIs('catalog.index') ? 'text-[#0f5132] font-bold' : '' }}">
                        Beranda
                    </a>
                    <a href="{{ route('catalog.index') }}#wahana" class="hover:text-[#0f5132] transition">
                        Wahana &amp; Satwa
                    </a>
                    <a href="{{ route('catalog.index') }}#kuliner" class="hover:text-[#0f5132] transition">
                        Kuliner
                    </a>
                    <a href="{{ route('catalog.index') }}#tiket" class="hover:text-[#0f5132] transition">
                        Harga Tiket
                    </a>
                    <a href="{{ route('catalog.index') }}#rombongan-sekolah" class="hover:text-[#0f5132] transition">
                        Paket Sekolah
                    </a>
                    @auth
                        <a href="{{ route('orders.index') }}" class="hover:text-[#0f5132] transition {{ request()->routeIs('orders.*') || request()->routeIs('etickets.*') ? 'text-[#0f5132] font-bold' : '' }}">
                            Pesanan Saya
                        </a>
                        @if(Auth::user()->isAdmin())
                            <a href="{{ route('admin.dashboard') }}" class="text-amber-700 hover:text-amber-800 font-bold transition">
                                Panel Admin
                            </a>
                        @endif
                    @endauth
                </div>
            </div>

            <!-- Right Actions -->
            <div class="hidden sm:flex items-center gap-3">
                <a href="{{ route('catalog.index') }}#tiket" class="px-4 py-2 rounded-xl bg-[#ea580c] hover:bg-[#c2410c] text-white text-xs sm:text-sm font-bold shadow-sm transition">
                    Beli Tiket
                </a>

                @auth
                    <x-dropdown align="right" width="56">
                        <x-slot name="trigger">
                            <button class="inline-flex items-center px-3 py-1.5 rounded-xl bg-slate-50 border border-slate-200 hover:bg-slate-100 text-sm font-medium text-slate-700 focus:outline-none transition gap-2">
                                @if(Auth::user()->avatar)
                                    <img src="{{ Auth::user()->avatar }}"
                                         alt="{{ Auth::user()->name }}"
                                         referrerpolicy="no-referrer"
                                         class="w-7 h-7 rounded-full object-cover border border-slate-200 shrink-0">
                                @else
                                    <span class="w-7 h-7 rounded-full bg-[#0f5132] text-white font-bold text-xs inline-flex items-center justify-center shrink-0">
                                        {{ strtoupper(substr(Auth::user()->name, 0, 1)) }}
                                    </span>
                                @endif
                                <span class="font-bold text-slate-800 text-xs max-w-[110px] truncate">{{ Auth::user()->name }}</span>
                                <svg class="fill-current h-4 w-4 text-slate-400" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20">
                                    <path fill-rule="evenodd" d="M5.293 7.293a1 1 0 011.414 0L10 10.586l3.293-3.293a1 1 0 111.414 1.414l-4 4a1 1 0 01-1.414 0l-4-4a1 1 0 010-1.414z" clip-rule="evenodd" />
                                </svg>
                            </button>
                        </x-slot>

                        <x-slot name="content">
                            @if(Auth::user()->isAdmin())
                                <x-dropdown-link :href="route('admin.dashboard')">
                                    Dashboard Admin
                                </x-dropdown-link>
                            @endif

                            <x-dropdown-link :href="route('orders.index')">
                                Riwayat Pesanan Saya
                            </x-dropdown-link>

                            <x-dropdown-link :href="route('profile.edit')">
                                Pengaturan Profil
                            </x-dropdown-link>

                            <form method="POST" action="{{ route('logout') }}">
                                @csrf
                                <x-dropdown-link :href="route('logout')"
                                        onclick="event.preventDefault(); this.closest('form').submit();">
                                    Keluar (Logout)
                                </x-dropdown-link>
                            </form>
                        </x-slot>
                    </x-dropdown>
                @else
                    <a href="{{ route('login') }}" class="px-3.5 py-2 rounded-xl border border-slate-300 text-slate-700 hover:bg-slate-50 text-xs sm:text-sm font-semibold transition">
                        Masuk
                    </a>
                    <a href="{{ route('register') }}" class="px-3.5 py-2 rounded-xl bg-[#0f5132] hover:bg-[#0b3d26] text-white text-xs sm:text-sm font-semibold transition">
                        Daftar
                    </a>
                @endauth
            </div>

            <!-- Hamburger (Mobile) -->
            <div class="flex items-center lg:hidden">
                <button @click="open = ! open" class="inline-flex items-center justify-center p-2 rounded-xl text-slate-600 hover:bg-slate-100 focus:outline-none transition">
                    <svg class="h-6 w-6" stroke="currentColor" fill="none" viewBox="0 0 24 24">
                        <path :class="{'hidden': open, 'inline-flex': ! open }" class="inline-flex" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16" />
                        <path :class="{'hidden': ! open, 'inline-flex': open }" class="hidden" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                    </svg>
                </button>
            </div>
        </div>
    </div>

    <!-- Responsive Mobile Menu -->
    <div :class="{'block': open, 'hidden': ! open}" class="hidden lg:hidden border-t border-slate-200 bg-white">
        <div class="py-3 px-4 space-y-1 text-sm font-semibold">
            <a href="{{ route('catalog.index') }}" class="block px-3 py-2 rounded-lg text-slate-800 hover:bg-slate-100">Beranda</a>
            <a href="{{ route('catalog.index') }}#wahana" class="block px-3 py-2 rounded-lg text-slate-700 hover:bg-slate-100">Wahana</a>
            <a href="{{ route('catalog.index') }}#tiket" class="block px-3 py-2 rounded-lg text-slate-700 hover:bg-slate-100">Harga Tiket</a>
            <a href="{{ route('catalog.index') }}#rombongan-sekolah" class="block px-3 py-2 rounded-lg text-slate-700 hover:bg-slate-100">Paket Sekolah</a>
            @auth
                <a href="{{ route('orders.index') }}" class="block px-3 py-2 rounded-lg text-slate-700 hover:bg-slate-100">Pesanan Saya</a>
                @if(Auth::user()->isAdmin())
                    <a href="{{ route('admin.dashboard') }}" class="block px-3 py-2 rounded-lg text-amber-700 font-bold hover:bg-amber-50">Panel Admin</a>
                @endif
            @endauth
        </div>

        @auth
            <div class="py-3 px-4 border-t border-slate-200">
                <div class="flex items-center gap-3 mb-2">
                    @if(Auth::user()->avatar)
                        <img src="{{ Auth::user()->avatar }}"
                             alt="{{ Auth::user()->name }}"
                             referrerpolicy="no-referrer"
                             class="w-9 h-9 rounded-full object-cover border border-slate-200 shrink-0">
                    @else
                        <span class="w-9 h-9 rounded-full bg-[#0f5132] text-white font-bold text-sm inline-flex items-center justify-center shrink-0">
                            {{ strtoupper(substr(Auth::user()->name, 0, 1)) }}
                        </span>
                    @endif
                    <div>
                        <div class="font-bold text-sm text-slate-900">{{ Auth::user()->name }}</div>
                        <div class="text-xs text-slate-500">{{ Auth::user()->email }}</div>
                    </div>
                </div>
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="w-full text-left px-3 py-2 rounded-lg text-sm text-red-700 font-semibold hover:bg-red-50">
                        Keluar (Logout)
                    </button>
                </form>
            </div>
        @else
            <div class="py-3 px-4 border-t border-slate-200 flex gap-2">
                <a href="{{ route('login') }}" class="flex-1 text-center py-2 rounded-xl border border-slate-300 text-sm font-semibold text-slate-700">Masuk</a>
                <a href="{{ route('register') }}" class="flex-1 text-center py-2 rounded-xl bg-[#0f5132] text-sm font-bold text-white">Daftar</a>
            </div>
        @endauth
    </div>
</nav>
