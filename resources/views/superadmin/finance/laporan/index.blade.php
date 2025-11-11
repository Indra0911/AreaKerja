@extends('superadmin.layouts.app')

@section('content')
    <!-- Header -->
    @include('superadmin.layouts.header', ['title' => 'Laporan Paket Harga'])

    <div class="p-6 space-y-8 mt-6">
        <!-- Tombol Paket Harga -->
        <div class="relative">
            <button onclick="toggleDropdown()"
                class="bg-orange-500 text-white px-5 h-10 rounded flex items-center space-x-2 hover:bg-orange-600 transition-colors">
                <span>Paket Harga</span>
                <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                </svg>
            </button>
            <!-- Isi Dropdown -->
            <div id="dropdownMenu" class="hidden absolute mt-2 w-40 bg-white shadow-md rounded-md z-10">
                <a href="{{ route('sa.paket-harga.index') }}" class="block px-4 py-2 hover:bg-gray-100">Paket Harga</a>
                <a href="{{ route('sa.finance.riwayat.index') }}" class="block px-4 py-2 hover:bg-gray-100">Riwayat</a>
                <a href="{{ route('sa.laporan.index') }}" class="block px-4 py-2 hover:bg-gray-100 bg-orange-50 font-medium text-orange-600">Laporan</a>
            </div> 
        </div>

        <!-- Filter Section -->
        <div class="bg-white rounded-xl shadow-md p-6">
            <h2 class="text-xl font-bold text-gray-800 mb-4">Filter Laporan</h2>
            <div class="grid grid-cols-1 md:grid-cols-4 gap-4">
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Jenis Paket</label>
                    <select class="w-full border border-gray-300 rounded-md px-3 py-2 focus:outline-none focus:ring-2 focus:ring-orange-300">
                        <option value="all">Semua</option>
                        <option value="koin">Paket Koin</option>
                        <option value="pembayaran">Paket Pembayaran</option>
                    </select>
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Dari Tanggal</label>
                    <input type="date" class="w-full border border-gray-300 rounded-md px-3 py-2 focus:outline-none focus:ring-2 focus:ring-orange-300">
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Sampai Tanggal</label>
                    <input type="date" class="w-full border border-gray-300 rounded-md px-3 py-2 focus:outline-none focus:ring-2 focus:ring-orange-300">
                </div>
                <div class="flex items-end">
                    <button class="w-full bg-orange-500 text-white px-4 py-2 rounded-md hover:bg-orange-600 transition-colors">
                        Terapkan Filter
                    </button>
                </div>
            </div>
        </div>

        <!-- Summary Cards -->
        <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
            <div class="bg-white rounded-xl shadow-md p-6">
                <div class="flex items-center">
                    <div class="p-3 rounded-full bg-blue-100 text-blue-600">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                        </svg>
                    </div>
                    <div class="ml-4">
                        <p class="text-sm font-medium text-gray-600">Total Pendapatan</p>
                        <p class="text-2xl font-bold text-gray-900">Rp 45.000.000</p>
                    </div>
                </div>
            </div>
            <div class="bg-white rounded-xl shadow-md p-6">
                <div class="flex items-center">
                    <div class="p-3 rounded-full bg-green-100 text-green-600">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                        </svg>
                    </div>
                    <div class="ml-4">
                        <p class="text-sm font-medium text-gray-600">Total Transaksi</p>
                        <p class="text-2xl font-bold text-gray-900">120</p>
                    </div>
                </div>
            </div>
            <div class="bg-white rounded-xl shadow-md p-6">
                <div class="flex items-center">
                    <div class="p-3 rounded-full bg-purple-100 text-purple-600">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z" />
                        </svg>
                    </div>
                    <div class="ml-4">
                        <p class="text-sm font-medium text-gray-600">Pelanggan Aktif</p>
                        <p class="text-2xl font-bold text-gray-900">85</p>
                    </div>
                </div>
            </div>
        </div>

        <!-- Export Button -->
        <div class="flex justify-end">
            <button class="bg-green-600 text-white px-4 py-2 rounded-md hover:bg-green-700 transition-colors flex items-center">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 mr-2" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4" />
                </svg>
                Export Data
            </button>
        </div>
        <div class="px-6 py-4 border-b">
            <h2 class="font-bold text-2xl text-gray-800">Laporan Transaksi Paket Harga</h2>
        </div>
        <!-- Laporan Table -->
        <div class="bg-white rounded-xl shadow-md overflow-hidden">
            
            
            <div class="overflow-x-auto">
                <table class="w-full text-sm text-gray-700">
                    <thead class="bg-orange-500 text-white">
                        <tr>
                            <th class="px-6 py-3 text-left font-medium">ID Transaksi</th>
                            <th class="px-6 py-3 text-left font-medium">Tanggal</th>
                            <th class="px-6 py-3 text-left font-medium">Jenis Paket</th>
                            <th class="px-6 py-3 text-left font-medium">Nama Paket</th>
                            <th class="px-6 py-3 text-left font-medium">Pelanggan</th>
                            <th class="px-6 py-3 text-right font-medium">Harga</th>
                            <th class="px-6 py-3 text-center font-medium">Status</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100">
                        <!-- Sample data rows -->
                        <tr class="hover:bg-gray-50">
                            <td class="px-6 py-3">#TRX001</td>
                            <td class="px-6 py-3">15/05/2023</td>
                            <td class="px-6 py-3">
                                <span class="px-2 py-1 bg-blue-100 text-blue-800 rounded-full text-xs">Paket Koin</span>
                            </td>
                            <td class="px-6 py-3">Paket Basic</td>
                            <td class="px-6 py-3">PT. Maju Bersama</td>
                            <td class="px-6 py-3 text-right">1.000 Koin</td>
                            <td class="px-6 py-3 text-center">
                                <span class="px-2 py-1 bg-green-100 text-green-800 rounded-full text-xs">Selesai</span>
                            </td>
                        </tr>
                        <tr class="hover:bg-gray-50">
                            <td class="px-6 py-3">#TRX002</td>
                            <td class="px-6 py-3">16/05/2023</td>
                            <td class="px-6 py-3">
                                <span class="px-2 py-1 bg-purple-100 text-purple-800 rounded-full text-xs">Paket Pembayaran</span>
                            </td>
                            <td class="px-6 py-3">Paket Premium</td>
                            <td class="px-6 py-3">CV. Sukses Selalu</td>
                            <td class="px-6 py-3 text-right">Rp 5.000.000</td>
                            <td class="px-6 py-3 text-center">
                                <span class="px-2 py-1 bg-green-100 text-green-800 rounded-full text-xs">Selesai</span>
                            </td>
                        </tr>
                        <tr class="hover:bg-gray-50">
                            <td class="px-6 py-3">#TRX003</td>
                            <td class="px-6 py-3">17/05/2023</td>
                            <td class="px-6 py-3">
                                <span class="px-2 py-1 bg-blue-100 text-blue-800 rounded-full text-xs">Paket Koin</span>
                            </td>
                            <td class="px-6 py-3">Paket Professional</td>
                            <td class="px-6 py-3">UD. Jaya Abadi</td>
                            <td class="px-6 py-3 text-right">5.000 Koin</td>
                            <td class="px-6 py-3 text-center">
                                <span class="px-2 py-1 bg-yellow-100 text-yellow-800 rounded-full text-xs">Proses</span>
                            </td>
                        </tr>
                        <tr class="hover:bg-gray-50">
                            <td class="px-6 py-3">#TRX004</td>
                            <td class="px-6 py-3">18/05/2023</td>
                            <td class="px-6 py-3">
                                <span class="px-2 py-1 bg-purple-100 text-purple-800 rounded-full text-xs">Paket Pembayaran</span>
                            </td>
                            <td class="px-6 py-3">Paket Enterprise</td>
                            <td class="px-6 py-3">PT. Global Teknologi</td>
                            <td class="px-6 py-3 text-right">Rp 10.000.000</td>
                            <td class="px-6 py-3 text-center">
                                <span class="px-2 py-1 bg-green-100 text-green-800 rounded-full text-xs">Selesai</span>
                            </td>
                        </tr>
                        <tr class="hover:bg-gray-50">
                            <td class="px-6 py-3">#TRX005</td>
                            <td class="px-6 py-3">19/05/2023</td>
                            <td class="px-6 py-3">
                                <span class="px-2 py-1 bg-blue-100 text-blue-800 rounded-full text-xs">Paket Koin</span>
                            </td>
                            <td class="px-6 py-3">Paket Basic</td>
                            <td class="px-6 py-3">CV. Mandiri Jaya</td>
                            <td class="px-6 py-3 text-right">1.000 Koin</td>
                            <td class="px-6 py-3 text-center">
                                <span class="px-2 py-1 bg-red-100 text-red-800 rounded-full text-xs">Batal</span>
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>

            <!-- Pagination -->
            <div class="px-6 py-4 border-t flex items-center justify-between">
                <div class="text-sm text-gray-700">
                    Menampilkan <span class="font-medium">1</span> sampai <span class="font-medium">5</span> dari <span class="font-medium">25</span> transaksi
                </div>
                <div class="flex space-x-2">
                    <button class="px-3 py-1 rounded border border-gray-300 text-gray-700 hover:bg-gray-100">
                        Sebelumnya
                    </button>
                    <button class="px-3 py-1 rounded border border-gray-300 bg-gray-100 text-gray-700 font-medium">
                        1
                    </button>
                    <button class="px-3 py-1 rounded border border-gray-300 text-gray-700 hover:bg-gray-100">
                        2
                    </button>
                    <button class="px-3 py-1 rounded border border-gray-300 text-gray-700 hover:bg-gray-100">
                        3
                    </button>
                    <button class="px-3 py-1 rounded border border-gray-300 text-gray-700 hover:bg-gray-100">
                        Selanjutnya
                    </button>
                </div>
            </div>
        </div>
    </div>

    <!-- Chart Section -->
    <div class="p-6">
        <div class="bg-white rounded-xl shadow-md p-6">
            <h2 class="text-xl font-bold text-gray-800 mb-4">Grafik Penjualan Paket</h2>
            <div class="h-80 flex items-center justify-center bg-gray-50 rounded-lg border border-dashed border-gray-300">
                <div class="text-center">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-16 w-16 mx-auto text-gray-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z" />
                    </svg>
                    <p class="mt-2 text-gray-500">Grafik akan ditampilkan di sini</p>
                </div>
            </div>
        </div>
    </div>

    <script>
        function toggleDropdown() {
            document.getElementById('dropdownMenu').classList.toggle('hidden');
        }

        // Close dropdown when clicking outside
        document.addEventListener('click', function(event) {
            const dropdown = document.getElementById('dropdownMenu');
            const button = event.target.closest('button');

            if (!button || !button.onclick || button.onclick.toString().indexOf('toggleDropdown') === -1) {
                dropdown.classList.add('hidden');
            }
        });
    </script>
@endsection