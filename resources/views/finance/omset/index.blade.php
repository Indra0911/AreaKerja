@extends('finance.layouts.app')
@section('content')
<main class="flex-1 overflow-y-auto">
      
 
    <!-- Header -->
    <div class="flex justify-between items-center p-2 border-b bg-transparan">
        <h1 class="text-2xl font-bold">Omset Perusahaan</h1>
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

    <!-- Konten Omset -->
    <div class="ml-2 p-6 bg-white shadow rounded-lg mt-4">
        <h2 class="text-lg font-semibold mb-4">Tampilkan Omset Perusahaan</h2>

        <div class="flex justify-end items-center gap-3 mb-4">
            <!-- Dropdown -->
            <div class="relative inline-block text-left">
              <button id="dropdownButton" 
    class="flex items-center justify-between bg-white border border-orange-500 text-orange-500 font-semibold px-3 py-1.5 rounded-xl shadow-sm focus:outline-none focus:ring-2 focus:ring-orange-400">
    Bulan ini
    <svg class="w-4 h-4 ml-2 text-orange-500" fill="none" stroke="currentColor" stroke-width="2"
        viewBox="0 0 24 24">
        <path stroke-linecap="round" stroke-linejoin="round" d="M19 9l-7 7-7-7" />
    </svg>
</button>


          
              <!-- Menu -->
              <div id="dropdownMenu" 
              class="hidden absolute mt-2 w-48 bg-white rounded-xl shadow-lg ring-1 ring-black ring-opacity-5 z-10">
              <ul class="space-y-1 px-2 text-gray-700 font-medium">
                <li>
                    <a href="#" 
                       class="inline-flex items-center px-4 py-2 w-full hover:bg-orange-100 hover:text-orange-500 rounded-md">
                        1 Bulan Terakhir
                    </a>
                </li>
                <li>
                    <a href="#" 
                       class="inline-flex items-center px-4 py-2 w-full hover:bg-orange-100 hover:text-orange-500 rounded-md">
                        3 Bulan Terakhir
                    </a>
                </li>
                <li>
                    <a href="#" 
                       class="inline-flex items-center px-4 py-2 w-full hover:bg-orange-100 hover:text-orange-500 rounded-md">
                        5 Bulan Terakhir
                    </a>
                </li>
                <li>
                    <a href="#" 
                       class="inline-flex items-center px-4 py-2 w-full hover:bg-orange-100 hover:text-orange-500 rounded-md">
                        7 Bulan Terakhir
                    </a>
                </li>
                <li>
                    <a href="#" 
                       class="inline-flex items-center px-4 py-2 w-full hover:bg-orange-100 hover:text-orange-500 rounded-md">
                        9 Bulan Terakhir
                    </a>
                </li>
                <li>
                    <a href="#" 
                       class="inline-flex items-center px-4 py-2 w-full hover:bg-orange-100 hover:text-orange-500 rounded-md">
                        12 Bulan Terakhir
                    </a>
                </li>
                <li>
                    <a href="#" 
                       class="inline-flex items-center px-4 py-2 w-full hover:bg-orange-100 hover:text-orange-500 rounded-md">
                        2 Tahun Terakhir
                    </a>
                </li>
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
                    
        

        <!-- Tabel Omset -->
        <div class="overflow-hidden rounded-xl border border-gray-200">
          <table class="w-full border-collapse text-lg"> <!-- text-lg biar lebih besar -->
              <thead>
                  <tr class="bg-orange-500 text-white">
                      <th colspan="2" class="px-6 py-3 text-center text-xl"> <!-- lebih besar -->
                          Daftar Omset Perusahaan
                      </th>
                  </tr>
              </thead>
              <tbody class="bg-white">
                  <tr class="border-b">
                      <td class="px-6 py-3 text-left">Januari 2023</td>
                      <td class="px-6 py-3 border-l text-right">Rp. 3.000.000</td>
                  </tr>
                  <tr class="border-b">
                      <td class="px-6 py-3 text-left">Februari 2023</td>
                      <td class="px-6 py-3 border-l text-right">Rp. 4.000.000</td>
                  </tr>
                  <tr class="border-b">
                      <td class="px-6 py-3 text-left">Maret 2023</td>
                      <td class="px-6 py-3 border-l text-right">Rp. 5.000.000</td>
                  </tr>
                  <tr>
                      <td class="px-6 py-3 text-left">April 2023</td>
                      <td class="px-6 py-3 border-l text-right">Rp. 6.000.000</td>
                  </tr>
                  <tr>
                      <td class="px-6 py-3 text-left">Mei 2023</td>
                      <td class="px-6 py-3 border-l text-right">Rp. 6.000.000</td>
                  </tr>
                  <tr>
                      <td class="px-6 py-3 text-left">Juni 2023</td>
                      <td class="px-6 py-3 border-l text-right">Rp. 6.000.000</td>
                  </tr>
                  <tr>
                      <td class="px-6 py-3 text-left">Juli 2023</td>
                      <td class="px-6 py-3 border-l text-right">Rp. 6.000.000</td>
                  </tr>
                  <tr>
                      <td class="px-6 py-3 text-left">Agustus 2023</td>
                      <td class="px-6 py-3 border-l text-right">Rp. 6.000.000</td>
                  </tr>
              </tbody>
          </table>
      </div> 

        
      <!-- Total & Rata-rata -->
      <div class="mt-6 space-y-2 text-lg">
        <div class="flex items-center">
            <span class="w-32">Total Omset</span>
            <span class="w-4 text-center">:</span>
            <span>Rp. 18.000.000,00</span>
        </div>
        <div class="flex items-center">
            <span class="w-32">Rata-rata</span>
            <span class="w-4 text-center">:</span>
            <span>Rp. 4.500.000,00</span>
        </div>
      </div>


        
        <!-- Garis pembatas full -->
        <hr class="my-4 border-t-2 border-orange-500">
        
        <!-- Tombol Unduh di kiri -->
        <div class="mt-4">
            <button class="bg-orange-500 hover:bg-orange-600 text-white px-6 py-2 rounded-full">
                Unduh
            </button>
        </div>
        
    </div>
</main>

<script src="//unpkg.com/alpinejs" defer></script>
@endsection
