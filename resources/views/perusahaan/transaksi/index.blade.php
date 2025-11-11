@extends('perusahaan.layouts.app')

@section('content')
<div class="flex justify-center mt-8 mb-10">
    <div class="bg-white rounded-2xl shadow-md p-8 w-[700px] text-sm border border-gray-100">

        <!-- Judul -->
        <h2 class="text-lg font-semibold mb-6">Detail Transaksi</h2>
        <hr class="my-6 border-gray-600">

        <div class="grid grid-cols-2 gap-8">
            <!-- Info Transaksi -->
            <div class="space-y-2 text-gray-700 leading-relaxed">
                <p><span class="font-medium">No. Transaksi:</span><br> AK007823327</p>
                <p><span class="font-medium ">Status Tagihan:</span><br>
                    <span class="bg-orange-100 text-orange-600 px-3 py-1 rounded-full text-xs font-semibold">Menunggu Pembayaran</span>
                </p>
                <p><span class="font-medium">Batas Pembayaran:</span>
                    <span class="text-orange-600">23 Jam 59 Menit 59 Detik</span>
                </p>
                <p><span class="font-medium">Waktu:</span><br> 25 Juni 2024</p>
                <p><span class="font-medium">Metode Pembayaran:</span><br> Transfer BANK BCA</p>
            </div>

            <!-- Rekening Tujuan -->
            <div class="border rounded-xl p-4 shadow-sm mt-5 text-center">
    <p class="font-semibold mb-3 text-left">Rekening Tujuan</p>

    <!-- Logo di atas -->
    <img src="{{ asset('img/bca.png') }}" alt="BCA Logo" class="w-24 mx-auto mb-2">

    <!-- Teks di bawah logo -->
    <div>
        <p class="font-medium text-sm text-gray-800">Bank BCA, Yogyakarta</p>
        <p class="text-xs text-gray-500">
            Saldo Rek: <span class="select-all">**** **** **** 1234</span>
        </p>
    </div>
</div>

        </div>


       <!-- Daftar Tagihan -->
<div class="border-gray-600 mt-6 text-sm rounded-md overflow-hidden">
    <!-- Header -->
    <div class="flex justify-between font-medium text-gray-600 py-2 px-3 bg-gray-100">
        <div class="w-1/2">Keterangan</div>
        <div class="w-1/4 text-center">Jumlah</div>
        <div class="w-1/4 text-right">Tagihan</div>
    </div>
</div>

<div class="border-b border-gray-300 mt-6">

    <!-- Item -->
    <div class="flex justify-between items-center py-2">
        <div class="w-1/2 text-gray-700">Pendaftaran Kandidat</div>
        <div class="w-1/4 text-center text-gray-700">1</div>
        <div class="w-1/4 text-right text-gray-700">Rp. 200.000</div>
    </div>
</div>

        <!-- Total -->
        <div class="border-b border-gray-300 text-sm mt-4 space-y-1">
            <div class="flex justify-between"><span>Tagihan</span><span>Rp. 200.000</span></div>
            <div class="flex justify-between"><span>Admin</span><span>Rp. 2.000</span></div>
            <div class="flex justify-between font-semibold"><span>Total</span><span>Rp. 202.000</span></div>
            <div class="flex justify-between font-semibold text-gray-700"><span>Total Tagihan</span><span>Rp. 202.000</span></div>
        </div>


        <!-- Tombol Upload Bukti -->
        <!-- Tombol Upload Bukti -->
<div class="mt-6 flex justify-left">
  <button id="openUploadModal"
    class="bg-green-500 text-white w-[150px] px-2 py-3 rounded-md font-medium text-sm 
           transition-all duration-300 ease-in-out transform 
           hover:bg-green-600 hover:scale-105 active:scale-95 shadow-md hover:shadow-lg">
    Upload Bukti
  </button>
</div>

        <!-- Petunjuk Pembayaran -->
        <div class="mt-10">
            <h3 class="font-semibold mb-3 text-base">Petunjuk Pembayaran</h3>
            <div class="space-y-2">

                <details class="border rounded-md px-4 py-2">
                    <summary class="cursor-pointer font-medium text-sm flex justify-between items-center">
                        Transfer mBanking
                            <i data-feather="chevron-down"></i>
                    </summary>
                    <div class="mt-2 text-sm text-gray-600 leading-relaxed">
                        1. Buka aplikasi mBanking BCA.<br>
                        2. Pilih menu Transfer → Antar Bank.<br>
                        3. Masukkan rekening tujuan.<br>
                        4. Masukkan jumlah tagihan.<br>
                        5. Konfirmasi & kirim.
                    </div>
                </details>

                <details class="border rounded-md px-4 py-2">
                    <summary class="cursor-pointer font-medium text-sm flex justify-between items-center">
                        Transfer iBanking
                        <i data-feather="chevron-down"></i>
                    </summary>
                    <div class="mt-2 text-sm text-gray-600 leading-relaxed">
                        Lakukan transfer melalui situs resmi Internet Banking BCA.
                    </div>
                </details>

                <details class="border rounded-md px-4 py-2">
                    <summary class="cursor-pointer font-medium text-sm flex justify-between items-center">
                        Transfer ATM
                        <i data-feather="chevron-down"></i>
                    </summary>
                    <div class="mt-2 text-sm text-gray-600 leading-relaxed">
                        Gunakan mesin ATM BCA untuk melakukan transfer ke rekening tujuan di atas.
                    </div>
                </details>
            </div>
        </div>
        <!-- Popup Upload Bukti -->
<div id="uploadModal"
    class="fixed inset-0 bg-black/50 flex items-center justify-center hidden z-50">
    <div class="bg-white rounded-2xl shadow-lg w-[400px] p-6 relative">
        <!-- Tombol close -->
        <button id="closeUploadModal" class="absolute top-3 right-3 text-gray-400 hover:text-gray-600">
            ✕
        </button>

        <!-- Judul -->
        <h3 class="text-base font-semibold mb-4">Upload Bukti Pembayaran</h3>

        <!-- Area upload -->
        <label for="buktiUpload"
            class="flex flex-col items-center justify-center w-full h-40 border-2 border-dashed border-orange-300 rounded-lg bg-orange-100 hover:bg-orange-200 cursor-pointer transition">
            <div class="flex flex-col items-center justify-center">
                <i data-feather="upload" class="text-orange-600"></i>
                <p class="text-sm text-orange-600">Klik atau seret file ke sini</p>
                <p class="text-xs text-gray-500 mt-1">Format: PNG, JPG, JPEG</p>
            </div>
            <input id="buktiUpload" type="file" class="hidden" accept=".png,.jpg,.jpeg" />
        </label>

        <!-- Tombol Simpan -->
        <div class="mt-5 flex justify-end">
            <button
                class="bg-green-500 hover:bg-green-600 text-white px-4 py-2 rounded-md text-sm font-medium transition">
                Simpan
            </button>
        </div>
    </div>
</div>

<!-- Script Modal -->
<script>
    document.getElementById('openUploadModal').addEventListener('click', function () {
        document.getElementById('uploadModal').classList.remove('hidden');
    });

    document.getElementById('closeUploadModal').addEventListener('click', function () {
        document.getElementById('uploadModal').classList.add('hidden');
    });

    // Klik di luar modal untuk menutup
    window.addEventListener('click', function (e) {
        const modal = document.getElementById('uploadModal');
        if (e.target === modal) {
            modal.classList.add('hidden');
        }
    });
</script>
    </div>
</div>
@endsection
