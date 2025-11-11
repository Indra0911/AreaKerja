@extends('superadmin.layouts.app')

@section('content')
    <!-- Header -->
    @include('superadmin.layouts.header', ['title' => 'Detail Transaksi Tunai'])

    <div class="p-6 mt-6">
        <div class="bg-white rounded-xl shadow-lg p-6">
            <div class="mb-6">
                <h2 class="text-2xl font-bold text-gray-800">Detail Transaksi Tunai</h2>
            </div>
            
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div>
                    <h3 class="text-lg font-semibold text-gray-700 mb-4">Informasi Transaksi</h3>
                    <div class="space-y-3">
                        <div class="flex justify-between">
                            <span class="text-gray-600">No. Referensi:</span>
                            <span class="font-medium">{{ $transaction->no_referensi }}</span>
                        </div>
                        <div class="flex justify-between">
                            <span class="text-gray-600">Jenis Transaksi:</span>
                            <span class="font-medium">{{ $transaction->pesanan }}</span>
                        </div>
                        <div class="flex justify-between">
                            <span class="text-gray-600">Tanggal:</span>
                            <span class="font-medium">{{ $transaction->created_at->format('d M Y H:i') }}</span>
                        </div>
                        <div class="flex justify-between">
                            <span class="text-gray-600">Status:</span>
                            <span class="font-medium text-green-600">{{ $transaction->status ?? 'Sukses' }}</span>
                        </div>
                    </div>
                </div>
                
                <div>
                    <h3 class="text-lg font-semibold text-gray-700 mb-4">Informasi Pelanggan</h3>
                    <div class="space-y-3">
                        <div class="flex justify-between">
                            <span class="text-gray-600">Nama:</span>
                            <span class="font-medium">{{ $transaction->user->name ?? $transaction->user->username }}</span>
                        </div>
                        <div class="flex justify-between">
                            <span class="text-gray-600">Email:</span>
                            <span class="font-medium">{{ $transaction->user->email }}</span>
                        </div>
                        <div class="flex justify-between">
                            <span class="text-gray-600">Sumber Dana:</span>
                            <span class="font-medium">{{ $transaction->sumberDana }}</span>
                        </div>
                    </div>
                </div>
            </div>
            
            <div class="mt-8 pt-6 border-t border-gray-200">
                <h3 class="text-lg font-semibold text-gray-700 mb-4">Detail Pembayaran</h3>
                <div class="bg-gray-50 rounded-lg p-4">
                    <div class="flex justify-between items-center text-xl font-bold">
                        <span>Total Tunai:</span>
                        <span>Rp. {{ number_format($transaction->total, 0, ',', '.') }}</span>
                    </div>
                </div>
            </div>
            
            @if($transaction->bukti)
                <div class="mt-8 pt-6 border-t border-gray-200">
                    <h3 class="text-lg font-semibold text-gray-700 mb-4">Bukti Pembayaran</h3>
                    <div class="flex justify-center">
                        <img src="{{ asset('storage/' . $transaction->bukti) }}" alt="Bukti Pembayaran" class="max-w-md rounded-lg shadow-md">
                    </div>
                </div>
            @endif
            
            <div class="mt-8 flex justify-center">
                <a href="{{ route('sa.finance.riwayat.showtunai') }}" class="bg-gray-200 hover:bg-gray-300 text-gray-800 font-semibold px-6 py-2 rounded-lg transition">
                    Kembali
                </a>
            </div>
        </div>
    </div>
@endsection