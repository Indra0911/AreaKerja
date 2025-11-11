@extends('finance.layouts.app')
@section('content')
<main class="flex-1 overflow-y-auto">
    <!-- Header -->
    <div class="flex justify-between items-center p-2 border-b bg-transparan">
        <h1 class="text-xl font-bold">Catatan Transaksi</h1>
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
<main class="flex-1 overflow-y-auto p-6">

    <!-- Header Laporan -->
    <div class="bg-white rounded-xl shadow p-6">

        <div class="border-b pb-4 mb-6 space-y-2">
            <!-- Baris 1: Logo + Icon -->
            <div class="flex items-center justify-between">
                <!-- Logo & Nama -->
                <div class="flex items-center space-x-2">
                    <img src="{{ asset('img/logo_aker.png') }}" alt="Logo" class="h-12">
                    <span class="text-orange-500 text-2xl font-bold">areakerja.com</span>
                </div>
        
                <!-- Tombol Aksi -->
                <div class="flex items-center gap-6">
                    <button class="text-orange-500 hover:text-orange-600">
                        <i data-feather="printer" class="w-6 h-6"></i>
                    </button>
                    <button class="text-orange-500 hover:text-orange-600">
                        <i data-feather="download" class="w-6 h-6"></i>
                    </button>
                </div>
            </div>
        
            <!-- Baris 2: Alamat + Info User -->
            <div class="flex items-start justify-between text-sm">
                <!-- Alamat -->
                <p class="leading-relaxed text-gray-700 max-w-md">
                    Jl. Laksda Adisucipto No.8A, Ambarrukmo, Caturtunggal, Kec.<br>
                    Depok, Kabupaten Sleman, Daerah Istimewa Yogyakarta 55281
                </p>
        
                <!-- Info User -->
                <div class="text-left space-y-1">
                    <p><span class="font-semibold">Username :</span> Finance</p>
                    <p><span class="font-semibold">Email :</span> finance.group@gmail.com</p>
                    <p><span class="font-semibold">No.Telp :</span> 0816342285322</p>
                </div>
            </div>
        </div>
        
    
        <!-- Judul -->
        <h2 class="text-lg font-bold mb-4">Laporan Transaksi Penghasilan</h2>
        <!-- Tabel -->
        <div class="overflow-x-auto rounded-lg border">
            <table class="min-w-full text-sm border-collapse">
                <thead class="bg-orange-500 text-white">
                    <tr>
                        <th class="px-4 py-2 text-left">Transaksi</th>
                        <th class="px-4 py-2 text-left">Perusahaan</th>
                        <th class="px-4 py-2 text-left">Jenis Transaksi</th>
                        <th class="px-4 py-2 text-left">Sumber Dana</th>
                        <th class="px-4 py-2 text-left">Nominal IDR</th>
                        <th class="px-4 py-2 text-left">Transaksi Koin</th>
                    </tr>
                </thead>
                <tbody class="divide-y">
                    <tr>
                        <td class="px-4 py-2">691174849221</td>
                        <td class="px-4 py-2">Applecorp.</td>
                        <td class="px-4 py-2">Pasang Lowongan</td>
                        <td class="px-4 py-2">BCA</td>
                        <td class="px-4 py-2">Rp. 1.000.000</td>
                        <td class="px-4 py-2 text-center">-</td>
                    </tr>
                    <tr>
                        <td class="px-4 py-2">691174849221</td>
                        <td class="px-4 py-2">Applecorp.</td>
                        <td class="px-4 py-2">Pasang Lowongan</td>
                        <td class="px-4 py-2">BCA</td>
                        <td class="px-4 py-2">Rp. 1.000.000</td>
                        <td class="px-4 py-2 text-center">-</td>
                    </tr>
                    <tr>
                        <td class="px-4 py-2">691174849221</td>
                        <td class="px-4 py-2">Applecorp.</td>
                        <td class="px-4 py-2">Pasang Lowongan</td>
                        <td class="px-4 py-2">Koin</td>
                        <td class="px-4 py-2">-</td>
                        <td class="px-4 py-2 text-center">30</td>
                    </tr>
                    <tr>
                        <td class="px-4 py-2">691174849221</td>
                        <td class="px-4 py-2">Applecorp.</td>
                        <td class="px-4 py-2">Pasang Lowongan</td>
                        <td class="px-4 py-2">Koin</td>
                        <td class="px-4 py-2">-</td>
                        <td class="px-4 py-2 text-center">30</td>
                    </tr>
                    <tr>
                        <td class="px-4 py-2">691174849221</td>
                        <td class="px-4 py-2">Applecorp.</td>
                        <td class="px-4 py-2">Pasang Lowongan</td>
                        <td class="px-4 py-2">Koin</td>
                        <td class="px-4 py-2">-</td>
                        <td class="px-4 py-2 text-center">30</td>
                    </tr>
                </tbody>
            </table>
        </div>
    
        <!-- Total -->
        <div class="mt-4 text-sm font-medium space-y-1">
            <div class="grid grid-cols-[150px_10px_1fr]">
                <span>Total Koin</span>
                <span>:</span>
                <span class="font-bold">90 Koin</span>
            </div>
            <div class="grid grid-cols-[150px_10px_1fr]">
                <span>Total Tunai</span>
                <span>:</span>
                <span class="font-bold">Rp. 2.000.000,00</span>
            </div>
        </div>
        
    </div>
    

</main>
@endsection
