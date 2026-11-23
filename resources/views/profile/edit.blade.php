<x-app-layout>
    <x-slot name="header">
        <div class="max-w-3xl mx-auto">
            <h1 class="text-xl sm:text-2xl font-extrabold text-slate-900">Pengaturan Profil Akun</h1>
            <p class="text-xs text-slate-500 mt-0.5">Perbarui informasi nama, email, nomor telepon/WhatsApp, dan kata sandi akun Anda.</p>
        </div>
    </x-slot>

    <div class="py-10">
        <div class="max-w-3xl mx-auto px-4 sm:px-6 lg:px-8 space-y-6">
            <div class="park-card p-6 sm:p-8">
                @include('profile.partials.update-profile-information-form')
            </div>

            <div class="park-card p-6 sm:p-8">
                @include('profile.partials.update-password-form')
            </div>

            @if(! auth()->user()->isAdmin())
                <div class="park-card p-6 sm:p-8 border-red-200">
                    @include('profile.partials.delete-user-form')
                </div>
            @endif
        </div>
    </div>
</x-app-layout>
