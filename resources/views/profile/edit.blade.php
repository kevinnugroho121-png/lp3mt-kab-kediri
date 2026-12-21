<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                {{ __('Pengaturan Akun') }}
            </h2>
            
            {{-- TOMBOL KEMBALI KE DASHBOARD (Penting untuk Navigasi) --}}
            <a href="{{ route('dashboard') }}" class="px-4 py-2 bg-gray-600 text-white rounded-md text-sm font-bold hover:bg-gray-700 transition shadow-sm flex items-center">
                &laquo; Kembali ke Dashboard
            </a>
        </div>
    </x-slot>

    <div class="py-4">
        <div class="max-w-7xl mx-auto px-3 sm:px-6 lg:px-8">
            
            {{-- GRID UTAMA 2 KOLOM SEIMBANG --}}
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4 items-start">
                
                {{-- KOLOM KIRI: INFORMASI PROFIL + DANGER ZONE --}}
                <div class="space-y-4">
                    <div class="p-4 sm:p-5 bg-white shadow-sm rounded-lg border border-gray-200 border-t-4 border-t-blue-500">
                        @include('profile.partials.update-profile-information-form')
                    </div>

                    <div class="p-4 sm:p-5 bg-red-50 shadow-sm rounded-lg border border-red-200 border-t-4 border-t-red-500">
                        @include('profile.partials.delete-user-form')
                    </div>
                </div>

                {{-- KOLOM KANAN: GANTI PASSWORD --}}
                <div class="p-4 sm:p-5 bg-white shadow-sm rounded-lg border border-gray-200 border-t-4 border-t-yellow-500">
                    @include('profile.partials.update-password-form')
                </div>

            </div>

        </div>
    </div>
</x-app-layout>