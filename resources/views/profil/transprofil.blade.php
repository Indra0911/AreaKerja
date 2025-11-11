@extends('publik.layouts.app')
@section('content')
<div x-data="{ showPopup: false, previewUrl: null }" class="max-w-3xl mx-auto bg-white shadow-md rounded-xl p-6 mt-6 mb-12">

    <h2 class="text-xl font-semibold mb-4">Detail Transaksi</h2>

    {{-- Info Transaksi --}}
    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
        <div>
            <p class="text-gray-600">No. Transaksi</p>
            <p class="font-semibold">AK0078223327</p>

            <p class="text-gray-600 mt-3">Status Tagihan</p>
            <span class="bg-orange-500 text-white text-sm px-3 py-1 rounded-md inline-block mt-1">
                Menunggu Pembayaran
            </span>

            <p class="text-sm text-red-500 mt-2">
                Batas Pembayaran : 23 Jam 59 Menit 59 Detik
            </p>

            <p class="text-gray-600 mt-3">Waktu</p>
            <p class="font-medium">25 Juni 2024</p>

            <p class="text-gray-600 mt-3">Metode Pembayaran</p>
            <p class="font-medium">Transfer BANK BCA</p>
        </div>

        <div class="flex items-center justify-center">
            <div class="border rounded-lg p-4 w-full text-center">
                <img src="{{ asset('img/logo_bca.png') }}" alt="BCA" class="h-15 mx-auto mb-2">
                <p class="font-semibold">Bank BCA, Yogyakarta</p>
                <p class="text-sm text-gray-500">Salin No.Rek</p>
            </div>
        </div>
    </div>

    {{-- Tabel Tagihan --}}
    <div class="mt-6">
        <table class="w-full text-sm border border-gray-200 rounded-lg">
            <thead>
                <tr class="bg-gray-100 text-gray-700">
                    <th class="text-left px-4 py-2">Keterangan</th>
                    <th class="text-left px-4 py-2">Jumlah</th>
                    <th class="text-left px-4 py-2">Tagihan</th>
                </tr>
            </thead>
            <tbody>
                <tr>
                    <td class="px-4 py-2">Pendaftaran Kandidat</td>
                    <td class="px-4 py-2">1</td>
                    <td class="px-4 py-2">Rp. 200.000</td>
                </tr>
            </tbody>
        </table>

        <div class="mt-4 text-sm">
            <div class="flex justify-between">
                <span>Tagihan</span><span>Rp. 200.000</span>
            </div>
            <div class="flex justify-between">
                <span>Admin</span><span>Rp. 2.000</span>
            </div>
            <div class="flex justify-between font-semibold">
                <span>Total</span><span>Rp. 222.000</span>
            </div>
            <div class="flex justify-between font-bold text-lg mt-2">
                <span>Total Tagihan</span><span>Rp. 202.000</span>
            </div>
        </div>
    </div>

    {{-- Tombol Trigger Popup --}}
    <div class="mt-6">
        <button @click="showPopup = true"
            class="bg-green-500 text-white px-4 py-2 rounded-md hover:bg-green-600">
            Upload Bukti Pembayaran
        </button>
    </div>

    {{-- Pop-Up Upload --}}
    <div x-show="showPopup" x-transition class="fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center z-50">
        <div class="bg-white rounded-xl shadow-lg w-full max-w-lg p-6 relative">
            <!-- Header -->
            <div class="flex justify-between items-center mb-4">
    <h2 class="text-lg font-semibold text-gray-800">Upload Bukti Pembayaran</h2>
    <a href="{{ route('profil.transprofil') }}" 
       class="text-gray-500 hover:text-gray-700 text-xl">
        &times;
    </a>
</div>


            <!-- Upload Box -->
            <div class="border-2 border-dashed border-orange-400 bg-orange-100 rounded-lg p-6 text-center cursor-pointer hover:bg-orange-200">
                <input type="file" id="fileUpload" class="hidden"
                       accept=".png,.jpg,.jpeg"
                       @change="previewUrl = URL.createObjectURL($event.target.files[0])" />
                <label for="fileUpload" class="cursor-pointer flex flex-col items-center">
                    <svg xmlns="http://www.w3.org/2000/svg" class="w-10 h-10 text-orange-500 mb-2" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 16V4a1 1 0 011-1h8a1 1 0 011 1v12m-4-4l4 4m0 0l-4 4m4-4H3"/>
                    </svg>
                    <span class="text-gray-600">Klik untuk unggah bukti pembayaran</span>
                </label>
            </div>

            <!-- Preview -->
            <template x-if="previewUrl">
                <div class="mt-4">
                    <p class="text-sm text-gray-600 mb-2">Preview:</p>
                    <img :src="previewUrl" alt="Preview Bukti" class="rounded-lg border max-h-64 mx-auto">
                </div>
            </template>

            <!-- Footer Info -->
            <div class="flex justify-between mt-4 text-sm text-gray-500">
                <span>Maksimal ukuran: 10MB</span>
                <span>Format Berkas: PNG, JPG, JPEG</span>
            </div>

            <!-- Tombol Aksi -->
            <div class="mt-6 flex justify-end">
                <button type="button" @click="showPopup = false"
                    class="px-4 py-2 bg-gray-300 rounded-lg hover:bg-gray-400 mr-2">
                    Batal
                </button>
                <button type="button"
                    class="px-4 py-2 bg-green-500 text-white rounded-lg hover:bg-green-600">
                    Upload
                </button>
            </div>
        </div>
    </div>

    {{-- Petunjuk Pembayaran --}}
    <div class="mt-8">
        <h3 class="font-semibold mb-3">Petunjuk Pembayaran</h3>
        <div class="space-y-2">
            <details class="border rounded-md p-3">
                <summary class="cursor-pointer font-medium">Transfer mBanking</summary>
                <p class="text-sm text-gray-600 mt-2">Langkah-langkah transfer via mBanking...</p>
            </details>
            <details class="border rounded-md p-3">
                <summary class="cursor-pointer font-medium">Transfer iBanking</summary>
                <p class="text-sm text-gray-600 mt-2">Langkah-langkah transfer via iBanking...</p>
            </details>
            <details class="border rounded-md p-3">
                <summary class="cursor-pointer font-medium">Transfer QRIS</summary>
                <p class="text-sm text-gray-600 mt-2">Langkah-langkah transfer via QRIS...</p>
            </details>
        </div>
    </div>
</div>
@endsection
