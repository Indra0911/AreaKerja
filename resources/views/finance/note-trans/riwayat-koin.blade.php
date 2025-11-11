@extends('finance.layouts.app')
@section('content')
<main class="flex-1 overflow-y-auto">
    <!-- Header -->
    <div class="flex justify-between mb-10 items-center p-2 border-b bg-transparan">
        <h1 class="text-2xl font-bold">Riwayat Koin</h1>
        <div class="flex items-center space-x-4">
            <!-- Notifikasi -->
            <style>
                @keyframes ring {
                  0% { transform: rotate(0); }
                  15% { transform: rotate(15deg); }
                  30% { transform: rotate(-15deg); }
                  45% { transform: rotate(10deg); }
                  60% { transform: rotate(-10deg); }
                  75% { transform: rotate(5deg); }
                  100% { transform: rotate(0); }
                }
                .ring-hover:hover {
                  animation: ring 0.6s ease-in-out;
                  transform-origin: top center;
                }
            </style>
            <div class="relative">
                <i data-feather="bell" class="w-6 h-6 text-gray-700 ring-hover"></i>
                <span class="absolute -top-2 -right-2 bg-red-600 text-white text-xs font-bold px-1.5 py-0.5 rounded-full">3</span>
            </div>
            <!-- Profil -->
            <div class="flex items-center gap-2 border border-orange-500 px-3 py-2 rounded-lg shadow-sm hover:shadow-md transition">
                <img src="{{ asset('img/logo_sevenInc.webp') }}" alt="logo" class="w-10 h-10">
                <div>
                    <p class="font-semibold text-sm">Seven Inc</p>
                    <p class="text-xs text-gray-500">financeseven@gmail.com</p>
                </div>
            </div>
        </div>
    </div>

    <div x-data="{ open: false }">
        {{-- Tabel Riwayat --}}
        <div class="overflow-hidden rounded-xl shadow">
            <table class="min-w-full table-auto text-sm text-gray-700 border-collapse rounded-xl overflow-hidden">
                <thead class="bg-orange-500 text-white">
                <tr>
                    <th class="px-4 py-2">No</th>
                    <th class="px-4 py-2">No. Referensi</th>
                    <th class="px-4 py-2">Jenis</th>
                    <th class="px-4 py-2">Dari</th>
                    <th class="px-4 py-2">Sumber Dana</th>
                    <th class="px-4 py-2">Total Koin</th>
                    <th class="px-4 py-2">Detail</th>
                    <th class="px-4 py-2">Status</th>
                </tr>
            </thead>
            <tbody>
                <tr class="border-b">
                    <td class="px-4 py-2">1</td>
                    <td class="px-4 py-2">991773493631</td>
                    <td class="px-4 py-2">Open CV</td>
                    <td class="px-4 py-2">AppleCorp.</td>
                    <td class="px-4 py-2">Koin AreaKerja</td>
                    <td class="px-4 py-2">999 Koin</td>
                    <td class="px-4 py-2 text-center">
                        <!-- Trigger Modal -->
                        <button @click="open = true" class="text-orange-500 hover:text-orange-700">
                            <i data-feather="file-text"></i>
                        </button>
                    </td>
                    <td class="px-4 py-2 text-green-500">Sukses</td>
                </tr>
                <tr class="border-b">
                    <td class="px-4 py-2">1</td>
                    <td class="px-4 py-2">991773493631</td>
                    <td class="px-4 py-2">Open CV</td>
                    <td class="px-4 py-2">AppleCorp.</td>
                    <td class="px-4 py-2">Koin AreaKerja</td>
                    <td class="px-4 py-2">999 Koin</td>
                    <td class="px-4 py-2 text-center">
                        <!-- Trigger Modal -->
                        <button @click="open = true" class="text-orange-500 hover:text-orange-700">
                            <i data-feather="file-text"></i>
                        </button>
                    </td>
                    <td class="px-4 py-2 text-green-500">Sukses</td>
                </tr>
                <tr class="border-b">
                    <td class="px-4 py-2">1</td>
                    <td class="px-4 py-2">991773493631</td>
                    <td class="px-4 py-2">Open CV</td>
                    <td class="px-4 py-2">AppleCorp.</td>
                    <td class="px-4 py-2">Koin AreaKerja</td>
                    <td class="px-4 py-2">999 Koin</td>
                    <td class="px-4 py-2 text-center">
                        <!-- Trigger Modal -->
                        <button @click="open = true" class="text-orange-500 hover:text-orange-700">
                            <i data-feather="file-text"></i>
                        </button>
                    </td>
                    <td class="px-4 py-2 text-green-500">Sukses</td>
                </tr>
            </tbody>
        </table>
    
        {{-- Modal Pop Up --}}
<div 
x-show="open" 
x-transition
class="fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center z-50"
>
<div class="bg-white rounded-2xl shadow-lg w-[340px] p-6 relative">
    
    <!-- Tombol Close -->
    <button 
        @click="open = false" 
        class="absolute top-3 right-3 text-gray-500 hover:text-black"
    >
        ✖
    </button>

    <!-- Isi Modal -->
    <div class="text-center space-y-4">

        <!-- Icon sukses -->
        <div class="flex justify-center">
            <div class="bg-orange-100 rounded-full p-3">
                <i data-feather="check" class="text-orange-500 w-8 h-8"></i>
            </div>
        </div>

        <!-- Judul -->
        <h2 class="text-xl font-bold">Top Up Berhasil</h2>

        <!-- Detail transaksi -->
        <div class="text-sm space-y-2">
            <div class="flex justify-between">
                <span>No.Transaksi</span>
                <span class="font-medium">081798973683</span>
            </div>
            <div class="flex justify-between items-center">
                <span>Status</span>
                <span class="bg-orange-500 text-white text-xs px-2 py-0.5 rounded-lg">
                    Berhasil
                </span>
            </div>
            <div class="flex justify-between">
                <span>Jenis Transaksi</span>
                <span class="font-medium">Open CV</span>
            </div>
            <div class="flex justify-between">
                <span>Nama Pengirim</span>
                <span class="font-medium">Seven Inc</span>
            </div>
            <div class="flex justify-between">
                <span>Nama Penerima</span>
                <span class="font-medium">Area Kerja</span>
            </div>
            <div class="flex justify-between">
                <span>Metode Pembayaran</span>
                <span class="font-medium">BCA</span>
            </div>
            <div class="flex justify-between">
                <span>Tgl/Waktu</span>
                <span class="font-medium">25 Juni 12:30 WIB</span>
            </div>
            <div class="flex justify-between">
                <span>Nominal</span>
                <span class="font-medium">999 Koin</span>
            </div>
            <div class="flex justify-between">
                <span>Biaya Admin</span>
                <span class="font-medium">-</span>
            </div>

            <!-- Garis pemisah -->
            <hr class="my-4 custom-hr">

            <div class="flex justify-between font-bold mb-8">
                <span>Total Pembayaran</span>
                <span>999 Koin</span>
            </div>
        </div>

        <!-- Footer -->
        <div class="flex flex-col items-center mt-8">
            <img src="{{ asset('img/logo_aker.png') }}" alt="Logo" class="w-12">
            <p class="text-xs text-gray-500 mt-1">
                Copyright © 2025 areakerja.com
            </p>
        </div>
    </div>
</div>
</div>

{{-- CSS khusus garis --}}
<style>
.custom-hr {
    border: 0;
    border-top: 3px dashed #000; /* tebal & hitam */
    margin: 0.5rem 0;
    opacity: 0.9;
    border-image: repeating-linear-gradient(
        to right,
        #000 0,
        #000 10px,
        transparent 10px,
        transparent 20px
    ) 1;
}
</style>

    



     
@endsection

 