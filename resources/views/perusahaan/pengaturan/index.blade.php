@extends('perusahaan.layouts.app')

@section('content')
<div class="bg-white min-h-screen flex flex-col" x-data="{ open:false, showPopup:false, open1:false}">
    <!-- Content -->
    <div class="flex-grow container mx-auto px-6 py-10">
        <!-- Header Perusahaan -->
        <div class="flex items-center space-x-4 mb-6">
            <img src="/img/logo_seveninc.webp" alt="Logo Perusahaan" class="h-20">
            <div>
                <h2 class="text-lg font-bold">Seven_Inc</h2>
                <p class="text-gray-600">Jasa TI dan Konsultan TI</p>
                <p class="text-gray-600">Jakarta Timur, DKI Jakarta, Indonesia</p>
            </div>
        </div>

        <!-- Dropdown Ganti Password -->
        <div class="space-y-4">
            <!-- Tombol -->
            <button @click="open = !open"
                class="bg-orange-500 text-white w-full md:w-1/10 py-3 rounded">
                Ganti Password
            </button><br>

            <!-- Isi Dropdown -->
            <div x-show="open" x-transition class="space-y-4 border p-4 rounded-md shadow">
                <div class="flex items-center space-x-4">
                    <label class="w-56 font-medium">Kata Sandi Lama</label>
                    <input type="password" placeholder="Masukkan Kata Sandi Lama"
                           class="flex-1 border rounded px-3 py-2">
                </div>
                <div class="flex items-center space-x-4">
                    <label class="w-56 font-medium">Kata Sandi Baru</label>
                    <input type="password" placeholder="Masukkan Kata Sandi Baru"
                           class="flex-1 border rounded px-3 py-2">
                </div>
                <div class="flex items-center space-x-4">
                    <label class="w-56 font-medium">Masukkan Kembali Kata Sandi Baru</label>
                    <input type="password" placeholder="Ulangi Kata Sandi Baru"
                           class="flex-1 border rounded px-3 py-2">
                </div>
            </div>

            <!-- Tombol Aksi -->
                <div class="flex justify-end space-x-2">
                    <button class="bg-orange-500 text-white px-6 py-2 rounded hover:bg-orange-600">
                        Batal
                    </button>
                    <a href="{{ route ('perusahaan.dashboard') }}" @click="showPopup = true"
                        class="bg-orange-500 text-white px-6 py-2 rounded hover:bg-orange-600">
                        Simpan
                    </a>
                </div>
        </div>
    </div>

    <!-- Popup -->
    <div x-show="showPopup" x-transition
        class="fixed inset-0 flex items-center justify-center bg-black bg-opacity-50 z-50">
        <div class="bg-white rounded-lg shadow-lg w-100 relative p-8 text-center">
            <!-- Tombol Close -->
            
            <!-- Icon -->
            <div class="flex justify-center mb-4">
                <div class="bg-orange-100 p-4 rounded-full">
                    <div class="bg-orange-500 text-white rounded-full w-10 h-10 flex items-center justify-center">
                        ✓
                    </div>
                </div>
            </div>

            <!-- Pesan -->
            <p class="text-lg font-medium">Password anda berhasil diganti</p>
        </div>
    </div>
</div>

<!-- Tambahkan Alpine.js -->
<script src="//unpkg.com/alpinejs" defer></script>
@endsection
