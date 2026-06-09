<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Dashboard Pelanggan
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-6">
            <div class="rounded-3xl bg-white p-6 shadow-sm ring-1 ring-black/5">
                <h1 class="text-2xl font-bold text-gray-900">Selamat datang, {{ auth()->user()->name }}</h1>
                <p class="mt-3 text-sm text-gray-600">Gunakan dashboard ini untuk mengelola pesanan Anda, melihat invoice, dan mengunggah bukti pembayaran.</p>

                <div class="mt-6 flex flex-col gap-3 sm:flex-row sm:items-center">
                    <a href="{{ route('dashboard') }}" class="inline-flex items-center justify-center rounded-full bg-indigo-900 px-5 py-3 text-sm font-semibold text-white hover:bg-indigo-800">Lihat Pesanan Saya</a>
                    <a href="{{ route('profile') }}" class="inline-flex items-center justify-center rounded-full border border-gray-300 bg-white px-5 py-3 text-sm font-semibold text-gray-700 hover:bg-gray-50">Ubah Profil</a>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
