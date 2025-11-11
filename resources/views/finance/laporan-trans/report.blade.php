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
    
<div class="p-6">

    <!-- Header -->
    <div class="flex justify-between items-center mb-6 ">
      <div>
        <p class="text-lg text-gray-800 font-medium">
            Laporan Transaksi Penghasilan
        </p>
        <p class="text-xs text-gray-800  font-medium">
            Hanya catatan transaksi dalam 12 bulan terakhir akan dipertahankan. 
            Silahkan download salinan PDF anda.
        </p>
    </div>
    
        
        <!-- User Box -->
       
    </div>
    <!-- Filter Periode -->
    <div class="flex justify-end items-center gap-3 mb-4">
        <!-- Dropdown -->
        <div class="relative inline-block text-left">
          <button id="dropdownButton" 
                  class="flex items-center justify-between w-48 bg-white border border-orange-500 text-orange-500 font-semibold px-4 py-2 rounded-xl shadow-sm focus:outline-none focus:ring-2 focus:ring-orange-400">
           Periode
            <svg class="w-5 h-5 ml-2 text-orange-500" fill="none" stroke="currentColor" stroke-width="2"
                 viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" d="M19 9l-7 7-7-7" />
            </svg>
          </button>
      
          <!-- Menu -->
          <div id="dropdownMenu" 
               class="hidden absolute mt-2 w-48 bg-white rounded-xl shadow-lg ring-1 ring-black ring-opacity-5 z-10">
            <ul class="py-2 text-gray-700 font-medium">
              <li><a href="#" class="block px-4 py-2 hover:bg-orange-100 hover:text-orange-500 rounded-md">Januari</a></li>
              <li><a href="#" class="block px-4 py-2 hover:bg-orange-100 hover:text-orange-500 rounded-md">Februari</a></li>
              <li><a href="#" class="block px-4 py-2 hover:bg-orange-100 hover:text-orange-500 rounded-md">Maret</a></li>
              <li><a href="#" class="block px-4 py-2 hover:bg-orange-100 hover:text-orange-500 rounded-md">April</a></li>
              <li><a href="#" class="block px-4 py-2 hover:bg-orange-100 hover:text-orange-500 rounded-md">Mei</a></li>
              <li><a href="#" class="block px-4 py-2 hover:bg-orange-100 hover:text-orange-500 rounded-md">Juni</a></li>
              <li><a href="#" class="block px-4 py-2 hover:bg-orange-100 hover:text-orange-500 rounded-md">Juli</a></li>
              <li><a href="#" class="block px-4 py-2 hover:bg-orange-100 hover:text-orange-500 rounded-md">Agustus</a></li>
              <li><a href="#" class="block px-4 py-2 hover:bg-orange-100 hover:text-orange-500 rounded-md">September</a></li>
              
            </ul>
          </div>
        </div>
      
        <!-- Tombol Cari -->
        <button class="bg-orange-500 text-white px-4 py-2 rounded-xl shadow hover:bg-orange-600 transition">
          Cari
        </button>
      </div>
      <script>
        const dropdownButton = document.getElementById('dropdownButton');
        const dropdownMenu = document.getElementById('dropdownMenu');
      
        // toggle buka tutup
        dropdownButton.addEventListener('click', () => {
          dropdownMenu.classList.toggle('hidden');
        });
      
        // klik di luar -> otomatis tutup
        window.addEventListener('click', (e) => {
          if (!dropdownButton.contains(e.target) && !dropdownMenu.contains(e.target)) {
            dropdownMenu.classList.add('hidden');
          }
        });
      
        // update teks tombol ketika pilih menu
        dropdownMenu.querySelectorAll('a').forEach(item => {
          item.addEventListener('click', (e) => {
            e.preventDefault();
            dropdownButton.childNodes[0].nodeValue = item.textContent.trim();
            dropdownMenu.classList.add('hidden');
          });
        });
      </script>

    <!-- Tabel Transaksi -->
    <div class="bg-white shadow rounded-lg overflow-hidden">
        
        <table class="min-w-full text-sm">
            <thead class="bg-orange-500 text-white">
                <tr>
                    <th class="text-left px-4 py-2">Tanggal</th>
                    <th class="text-left px-4 py-2">Jenis Transaksi</th>
                    <th class="text-left px-4 py-2">Penghasilan</th>
                    <th class="text-left px-4 py-2">Koin</th>
                    <th class="text-center px-4 py-2">Detail</th>
                </tr>
            </thead>
            <tbody class="divide-y">
                @for ($i = 0; $i < 6; $i++)
                    <tr>
                        <td class="px-4 py-2">25 Juni 2024</td>
                        <td class="px-4 py-2">Top Up</td>
                        <td class="px-4 py-2">Rp. 1.000.000</td>
                        <td class="px-4 py-2">10</td>
                        <td class="px-4 py-2 text-center">
                            <a href="{{route('finance.laporan-trans.show')}}" class="text-orange-500 hover:text-orange-700">
                                <i data-feather="file-text" class="w-5 h-5"></i>
                            </a>
                        </td>
                    </tr>
                @endfor
            </tbody>
        </table>
    </div>
</div>
@endsection
