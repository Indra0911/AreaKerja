@extends('superadmin.layouts.app')

@section('content')
    <!-- Header -->
    @include('superadmin.layouts.header', ['title' => 'Riwayat Harga'])

    <div class="p-6 mt-6 space-y-8">
        <!-- Dropdown Riwayat -->
        <div class="relative inline-block">
            <button onclick="toggleDropdown()"
                class="bg-orange-500 text-white px-5 h-10 rounded-lg flex items-center space-x-2 hover:bg-orange-600 transition">
                <span>Riwayat</span>
                <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24"
                    stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M19 9l-7 7-7-7" />
                </svg>
            </button>

            <!-- Isi Dropdown -->
            <div id="dropdownMenu" class="hidden absolute mt-2 w-40 bg-white shadow-md rounded-md z-10">
                <a href="{{ route('sa.paket-harga.index') }}" class="block px-4 py-2 hover:bg-gray-100">Paket Harga</a>
                <a href="{{ route('sa.finance.riwayat.index') }}" class="block px-4 py-2 hover:bg-gray-100  bg-orange-50 font-medium text-orange-600">Riwayat</a>
                <a href="{{ route('sa.laporan.index') }}" class="block px-4 py-2 hover:bg-gray-100">Laporan</a>
            </div>
        </div>

        <!-- Search Section -->
        <div class="bg-white p-4 rounded-lg shadow">
            <form method="GET" action="{{ route('sa.finance.riwayat.index') }}" class="flex">
                <input type="text" name="search" value="{{ $search ?? '' }}" placeholder="No. Referensi, Pesanan, dll"
                    class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-orange-500">
                <button type="submit"
                    class="bg-orange-500 hover:bg-orange-600 text-white px-6 py-2 rounded-r-lg transition">
                    Cari
                </button>
            </form>
        </div>

       
        <!-- Summary Cards -->
        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            <!-- Total Tunai -->
            <div class="bg-white p-5 rounded-xl shadow">
                <div class="flex justify-between items-center">
                    <div>
                        <p class="text-gray-500">Total Tunai</p>
                        <div class="flex items-center">
                            <img src="{{ asset('icon/tunai.png') }}" alt="Icon Tunai" class="w-8 h-8 mr-2">
                            <p class="text-2xl font-bold">Rp. {{ number_format($totalCash, 0, ',', '.') }}</p>
                        </div>
                    </div>
                    <div class="bg-orange-100 p-3 rounded-full">
                        <img src="{{ asset('icon/tunai.png') }}" alt="Icon Tunai" class="w-6 h-6">
                    </div>
                </div>
                <div class="mt-4">
                    <a href="{{ route('sa.finance.riwayat.showtunai') }}" class="text-orange-500 hover:text-orange-600 text-sm font-medium">
                        Lihat Detail <i data-feather="arrow-right" class="w-4 h-4 inline"></i>
                    </a>
                </div>
            </div>            

            <!-- Total Koin -->
            <div class="bg-white p-5 rounded-xl shadow">
                <div class="flex justify-between items-center">
                    <div>
                        <p class="text-gray-500">Total Koin</p>
                        <div class="flex items-center">
                            <img src="{{ asset('icon/koin-1.png') }}" alt="Koin" class="w-8 h-8 mr-2 object-cover rounded-full">
                            <p class="text-2xl font-bold">{{ $totalCoins }}</p>
                        </div>
                    </div>
                    <div class="bg-orange-100 p-3 rounded-full">
                        <img src="{{ asset('icon/koin-1.png') }}" alt="Koin" class="w-6 h-6 object-cover rounded-full">
                    </div>
                </div>
                <div class="mt-4">
                    <a href="{{ route('sa.finance.riwayat.showkoin') }}" class="text-orange-500 hover:text-orange-600 text-sm font-medium">
                        Lihat Detail <i data-feather="arrow-right" class="w-4 h-4 inline"></i>
                    </a>
                </div>
            </div>
        </div>


        <!-- Riwayat Tunai -->
        <div>
            <div class="flex justify-between items-center mb-3">
                <h2 class="font-bold text-xl">Riwayat Tunai</h2>
                <a href="{{ route('sa.finance.riwayat.showtunai') }}" class="text-orange-500 hover:text-orange-600 text-sm">
                    Lihat Semua <i data-feather="arrow-right" class="w-4 h-4 inline"></i>
                </a>
            </div>
            <div class="bg-white rounded-2xl shadow-lg overflow-hidden border border-gray-200">
                <table class="w-full text-sm text-gray-700 border-collapse">
                    <thead>
                        <tr class="bg-orange-500 text-white">
                            <th class="px-4 py-3 rounded-tl-lg">No</th>
                            <th class="px-4 py-3">No. Referensi</th>
                            <th class="px-4 py-3">Jenis</th>
                            <th class="px-4 py-3">Dari</th>
                            <th class="px-4 py-3">Sumber Dana</th>
                            <th class="px-4 py-3 text-center">Total</th>
                            <th class="px-4 py-3 text-center">Status</th>
                            <th class="px-4 py-3 text-center rounded-tr-lg">Detail</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100 text-center">
                        @forelse ($cashTransactions as $index => $transaction)
                            <tr class="hover:bg-gray-50 transition">
                                <td class="px-4 py-3 text-center">{{ $index + 1 }}</td>
                                <td class="px-4 py-3">{{ $transaction->no_referensi }}</td>
                                <td class="px-4 py-3">{{ $transaction->pesanan }}</td>
                                <td class="px-4 py-3">{{ $transaction->dari }}</td>
                                <td class="px-4 py-3">{{ $transaction->sumberDana }}</td>
                                <td class="px-4 py-3 text-center">
                                    <div class="flex items-center justify-center">
                                        <img src="{{ asset('icon/tunai.png') }}" 
                                             alt="Tunai" 
                                             class="w-5 h-5 mr-1 object-contain">
                                        <span>Rp. {{ number_format($transaction->total, 0, ',', '.') }}</span>
                                    </div>
                                </td>                                                                <td class="px-4 py-3 text-center text-green-600 font-semibold">{{ $transaction->status ?? 'Sukses' }}</td>
                                <td class="px-4 py-3 text-center">
                                    <button onclick="showReceipt('cash', {{ $transaction->id }})" 
                                        class="text-blue-500 hover:text-blue-700 transition">
                                        <i data-feather="eye" class="w-5 h-5"></i>
                                    </button>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="8" class="px-4 py-8 text-center text-gray-500">
                                    Tidak ada data riwayat tunai
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        <!-- Riwayat Koin -->
        <div>
            <div class="flex justify-between items-center mb-3">
                <h2 class="font-bold text-xl">Riwayat Koin</h2>
                <a href="{{ route('sa.finance.riwayat.showkoin') }}" class="text-orange-500 hover:text-orange-600 text-sm">
                    Lihat Semua <i data-feather="arrow-right" class="w-4 h-4 inline"></i>
                </a>
            </div>
            <div class="bg-white rounded-2xl shadow-lg overflow-hidden border border-gray-200">
                <table class="w-full text-sm text-gray-700 border-collapse">
                    <thead>
                        <tr class="bg-orange-500 text-white">
                            <th class="px-4 py-3 rounded-tl-lg">No</th>
                            <th class="px-4 py-3">No. Referensi</th>
                            <th class="px-4 py-3">Pesanan</th>
                            <th class="px-4 py-3">Dari</th>
                            <th class="px-4 py-3">Sumber Dana</th>
                            <th class="px-4 py-3 text-center">Total</th>
                            <th class="px-4 py-3 text-center">Status</th>
                            <th class="px-4 py-3 text-center rounded-tr-lg">Detail</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100 text-center">
                        @forelse ($coinTransactions as $index => $transaction)
                            <tr class="hover:bg-gray-50 transition">
                                <td class="px-4 py-3 text-center">{{ $index + 1 }}</td>
                                <td class="px-4 py-3">{{ $transaction->no_referensi }}</td>
                                <td class="px-4 py-3">{{ $transaction->pesanan }}</td>
                                <td class="px-4 py-3">{{ $transaction->dari }}</td>
                                <td class="px-4 py-3">{{ $transaction->sumber_dana }}</td>
                                <td class="px-4 py-3 text-right">
                                    <div class="flex items-center justify-end">
                                        <img src="{{ asset('icon/koin-1.png') }}" alt="Koin" class="w-5 h-5 mr-1">
                                        {{ number_format($transaction->total, 0, ',', '.') }}
                                    </div>
                                </td>
                                <td class="px-4 py-3 text-center text-green-600 font-semibold">Sukses</td>
                                <td class="px-4 py-3 text-center">
                                    <button onclick="showReceipt('koin', {{ $transaction->id }})" 
                                        class="text-blue-500 hover:text-blue-700 transition">
                                        <i data-feather="eye" class="w-5 h-5"></i>
                                    </button>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="8" class="px-4 py-8 text-center text-gray-500">
                                    Tidak ada data riwayat koin
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <!-- Modal Struk Transaksi -->
    <div id="receiptModal" class="fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center z-50 hidden">
        <div class="bg-white rounded-xl shadow-2xl w-full max-w-2xl max-h-[90vh] overflow-y-auto">
            <div class="p-6">
                <div class="flex justify-between items-center mb-6">
                    <h2 class="text-2xl font-bold text-gray-800">Struk Transaksi</h2>
                    <button onclick="closeReceiptModal()" class="text-gray-500 hover:text-gray-700">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-8 w-8" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                        </svg>
                    </button>
                </div>

                <div id="receiptContent" class="space-y-4">
                    <!-- Content will be loaded dynamically -->
                </div>

                <div class="flex justify-center mt-6">
                    <button onclick="closeReceiptModal()" 
                        class="bg-gray-200 hover:bg-gray-300 text-gray-800 font-semibold px-6 py-2 rounded-lg transition">
                        Tutup
                    </button>
                </div>
            </div>
        </div>
    </div>

    <script>
        function toggleDropdown() {
            const menu = document.getElementById('dropdownMenu');
            menu.classList.toggle('hidden');

            // Tutup jika klik di luar
            document.addEventListener('click', function handleClickOutside(e) {
                if (!menu.contains(e.target) && !e.target.closest('button')) {
                    menu.classList.add('hidden');
                    document.removeEventListener('click', handleClickOutside);
                }
            });
        }

        // Modal functions
        function showReceipt(type, id) {
            const modal = document.getElementById('receiptModal');
            const content = document.getElementById('receiptContent');
            
            // Show loading state
            content.innerHTML = `
                <div class="flex justify-center items-center h-64">
                    <div class="animate-spin rounded-full h-12 w-12 border-t-2 border-b-2 border-orange-500"></div>
                </div>
            `;
            
            modal.classList.remove('hidden');
            document.body.style.overflow = 'hidden';
            
            // Fetch receipt data
            let url = type === 'cash' 
                ? `/superadmin/finance/riwayat/receipt/cash/${id}`
                : `/superadmin/finance/riwayat/receipt/koin/${id}`;
                
            fetch(url)
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        let receiptHtml = `
                            <div class="border-2 border-dashed border-gray-300 rounded-lg p-6">
                                <div class="text-center mb-6">
                                    <h3 class="text-xl font-bold">STRUK TRANSAKSI</h3>
                                    <p class="text-gray-500">${data.receipt.tanggal}</p>
                                </div>
                                
                                <div class="space-y-3 mb-6">
                                    <div class="flex justify-between">
                                        <span class="text-gray-600">No. Referensi:</span>
                                        <span class="font-medium">${data.receipt.no_referensi}</span>
                                    </div>
                                    <div class="flex justify-between">
                                        <span class="text-gray-600">Jenis Transaksi:</span>
                                        <span class="font-medium">${data.receipt.pesanan}</span>
                                    </div>
                                    <div class="flex justify-between">
                                        <span class="text-gray-600">Pelanggan:</span>
                                        <span class="font-medium">${data.receipt.user}</span>
                                    </div>
                                    <div class="flex justify-between">
                                        <span class="text-gray-600">Sumber Dana:</span>
                                        <span class="font-medium">${data.receipt.sumber_dana}</span>
                                    </div>
                                </div>
                                
                                <div class="border-t border-b border-gray-200 py-4 my-4">
                        `;
                        
                        if (type === 'cash') {
                            receiptHtml += `
                                <div class="flex justify-between text-lg font-bold">
                                    <span>Total:</span>
                                    <span>Rp. ${number_format(data.receipt.total, 0, ',', '.')}</span>
                                </div>
                            `;
                        } else {
                            receiptHtml += `
                                <div class="flex justify-between items-center text-lg font-bold">
                                    <span>Total:</span>
                                    <div class="flex items-center">
                                        <img src="{{ asset('icon/koin-1.png') }}" alt="Koin" class="w-6 h-6 mr-1">
                                        <span>${number_format(data.receipt.total, 0, ',', '.')}</span>
                                    </div>
                                </div>
                            `;
                        }
                        
                        receiptHtml += `
                                </div>
                                
                                <div class="text-center mt-6">
                                    <p class="text-gray-500">Terima kasih atas transaksi Anda</p>
                                    <p class="text-gray-400 text-sm mt-2">Status: <span class="text-green-600 font-semibold">${data.receipt.status}</span></p>
                                </div>
                            </div>
                        `;
                        
                        content.innerHTML = receiptHtml;
                    } else {
                        content.innerHTML = `
                            <div class="text-center py-10">
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-16 w-16 mx-auto text-red-500" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.662 1.732-3L13.732 4c-.77-1.338-2.694-1.338-3.464 0L4.34 16c-.77 1.338.192 3 1.732 3z" />
                                </svg>
                                <h3 class="text-xl font-bold mt-4">Gagal Memuat Data</h3>
                                <p class="text-gray-600 mt-2">${data.message}</p>
                            </div>
                        `;
                    }
                })
                .catch(error => {
                    content.innerHTML = `
                        <div class="text-center py-10">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-16 w-16 mx-auto text-red-500" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.662 1.732-3L13.732 4c-.77-1.338-2.694-1.338-3.464 0L4.34 16c-.77 1.338.192 3 1.732 3z" />
                            </svg>
                            <h3 class="text-xl font-bold mt-4">Terjadi Kesalahan</h3>
                            <p class="text-gray-600 mt-2">Tidak dapat terhubung ke server</p>
                        </div>
                    `;
                });
        }

        function closeReceiptModal() {
            const modal = document.getElementById('receiptModal');
            modal.classList.add('hidden');
            document.body.style.overflow = 'auto';
        }

        // Format number function
        function number_format(number, decimals, decPoint, thousandsSep) {
            number = (number + '').replace(/[^0-9+\-Ee.]/g, '');
            const n = !isFinite(+number) ? 0 : +number;
            const prec = !isFinite(+decimals) ? 0 : Math.abs(decimals);
            const sep = (typeof thousandsSep === 'undefined') ? ',' : thousandsSep;
            const dec = (typeof decPoint === 'undefined') ? '.' : decPoint;
            let s = '';
            const toFixedFix = function(n, prec) {
                const k = Math.pow(10, prec);
                return '' + Math.round(n * k) / k;
            };
            s = (prec ? toFixedFix(n, prec) : '' + Math.round(n)).split('.');
            if (thousandsSep > 0) {
                const re = /(-?\d+)(\d{3})/;
                while (re.test(s[0])) {
                    s[0] = s[0].replace(re, '$1' + sep + '$2');
                }
            }
            if ((s[1] || '').length < prec) {
                s[1] = s[1] || '';
                s[1] += new Array(prec - s[1].length + 1).join('0');
            }
            return s.join(dec);
        }

        // Render Feather Icons
        feather.replace();
    </script>
@endsection