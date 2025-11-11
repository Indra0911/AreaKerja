@extends('superadmin.layouts.app')

@section('content')
    <!-- Header -->
    @include('superadmin.layouts.header', ['title' => 'Riwayat Tunai'])

    <div class="p-6 mt-6">
        <!-- Filter Section -->
        <div class="bg-white p-4 rounded-lg shadow mb-6">
            <form method="GET" action="{{ route('sa.finance.riwayat.showtunai') }}" class="grid grid-cols-1 md:grid-cols-4 gap-4">
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Pencarian</label>
                    <input type="text" name="search" value="{{ request('search') }}" placeholder="No. Referensi, Pesanan, dll"
                        class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-orange-500">
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Tanggal Mulai</label>
                    <input type="date" name="start_date" value="{{ request('start_date') }}"
                        class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-orange-500">
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Tanggal Akhir</label>
                    <input type="date" name="end_date" value="{{ request('end_date') }}"
                        class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-orange-500">
                </div>
                <div class="flex items-end">
                    <button type="submit"
                        class="w-full bg-orange-500 hover:bg-orange-600 text-white px-4 py-2 rounded-md transition">
                        Filter
                    </button>
                </div>
            </form>
        </div>

        <!-- Summary Card -->
        <div class="bg-white p-5 rounded-xl shadow mb-6">
            <div class="flex justify-between items-center">
                <div>
                    <p class="text-gray-500">Total Tunai</p>
                    <div class="flex items-center">
                        <img src="{{ asset('icon/tunai.png') }}" 
                            alt="Icon Tunai" 
                            class="w-8 h-8 mr-2 object-contain">
                        <p class="text-2xl font-bold">Rp. {{ number_format($total, 0, ',', '.') }}</p>
                    </div>
                </div>
                <div class="bg-orange-100 p-3 rounded-full">
                    <img src="{{ asset('icon/tunai.png') }}" 
                        alt="Icon Tunai" 
                        class="w-6 h-6 object-contain">
                </div>
            </div>
        </div>


        <!-- Riwayat Tunai -->
        <div>
            <h2 class="font-bold text-xl mb-3">Riwayat Tunai</h2>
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
                            <th class="px-4 py-3 text-center">Detail</th>
                            <th class="px-4 py-3 text-center rounded-tr-lg">Status</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100 text-center">
                        @forelse ($transactions as $index => $transaction)
                            <tr class="hover:bg-gray-50 transition">
                                <td class="px-4 py-3 text-center">{{ $transactions->firstItem() + $index }}</td>
                                <td class="px-4 py-3">{{ $transaction->no_referensi }}</td>
                                <td class="px-4 py-3">{{ $transaction->pesanan }}</td>
                                <td class="px-4 py-3">{{ $transaction->user->name ?? $transaction->user->username }}</td>
                                <td class="px-4 py-3">{{ $transaction->sumberDana }}</td>
                                <td class="px-4 py-3 text-center">
                                    <div class="flex items-center justify-center">
                                        <img src="{{ asset('icon/tunai.png') }}" 
                                             alt="Tunai" 
                                             class="w-5 h-5 mr-1 object-contain">
                                        <span>Rp. {{ number_format($transaction->total, 0, ',', '.') }}</span>
                                    </div>
                                </td>                                                                <td class="px-4 py-3 text-center">
                                    <div class="flex items-center justify-center">
                                        <a href="{{ route('sa.finance.riwayat.receiptCash', $transaction->id) }}" 
                                           class="text-orange-500 hover:text-orange-600">
                                            <i data-feather="file-text" class="w-5 h-5"></i>
                                        </a>
                                    </div>
                                </td>
                                
                                <td class="px-4 py-3 text-center text-green-600 font-semibold">Sukses</td>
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
                <div class="bg-white px-4 py-3 flex items-center justify-between border-t border-gray-200 sm:px-6">
                    <div class="hidden sm:flex-1 sm:flex sm:items-center sm:justify-between">
                        <div>
                            <p class="text-sm text-gray-700">
                                Menampilkan
                                <span class="font-medium">{{ $transactions->firstItem() }}</span>
                                hingga
                                <span class="font-medium">{{ $transactions->lastItem() }}</span>
                                dari
                                <span class="font-medium">{{ $transactions->total() }}</span>
                                hasil
                            </p>
                        </div>
                        <div>
                            {{ $transactions->links() }}
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script>
        // Render Feather Icons
        feather.replace();
    </script>
@endsection