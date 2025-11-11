@extends('perusahaan.layouts.app')

@section('content')

<div class="max-w-2xl mx-auto p-8 bg-white rounded-2xl shadow mt-10 mb-20 relative">
  <h2 class="text-2xl font-bold text-gray-800 mb-6">Detail Pembayaran</h2>

  <!-- Detail Pembayaran -->
  <div class="border border-orange-500 rounded-lg p-4 space-y-2 text-sm">
    <div class="flex justify-between"><span>No. Transaksi</span><span>081798973683</span></div>
    <div class="flex justify-between"><span>Nama Pengirim</span><span>Jason Statham</span></div>
    <div class="flex justify-between"><span>Nama Penerima</span><span>Area Kerja</span></div>
    <div class="flex justify-between items-center">
      <span>Metode Pembayaran</span>
      <span class="bg-orange-500 text-white text-xs px-2 py-1 rounded">BCA</span>
    </div>
    <div class="flex justify-between"><span>Tgl/Waktu</span><span>25 Juni 12:30 WIB</span></div>
    <div class="flex justify-between"><span>Jumlah Deposit</span><span>Rp. 200.000</span></div>
    <div class="flex justify-between"><span>Biaya Admin</span><span>Rp. 2.000</span></div>
    <hr class="border-b-dashed">
    <div class="flex justify-between font-bold"><span>Total Pembayaran</span><span>Rp. 202.000</span></div>
  </div>

  <!-- Tombol -->
  <div class="flex justify-between mt-8">
    <a href="#" class="text-orange-500 font-medium">Kembali</a>
    <button onclick="openPopup('popupSuccess')"
      class="bg-orange-500 hover:bg-orange-600 text-white px-6 py-2 rounded-lg font-medium transition">
      Konfirmasi
    </button>
  </div>
</div>

<!-- POPUP SUKSES PEMBAYARAN -->
<div id="popupSuccess" class="hidden fixed inset-0 flex items-center justify-center bg-black bg-opacity-50 z-50">
  <div class="bg-white rounded-2xl w-96 shadow-lg p-6 text-center relative animate-fadeIn">

    <!-- Tombol Close -->
    <button onclick="closePopup('popupSuccess')" 
            class="absolute top-3 right-3 text-gray-500 hover:text-red-500 text-xl font-bold">&times;</button>

    <!-- Judul -->
    <h2 class="text-lg font-bold mb-3">Top Up Berhasil</h2>

    <!-- Icon -->
    <div class="flex justify-center mb-3">
      <div class="w-14 h-14 flex items-center justify-center rounded-full bg-orange-100">
        <div class="w-10 h-10 flex items-center justify-center rounded-full bg-orange-500 text-white text-2xl">
          ✓
        </div>
      </div>
    </div>

    <!-- Jumlah -->
    <div class="text-3xl font-bold text-orange-500 mb-2 flex items-center justify-center gap-2">
      +100 
      <img src="/icon/koin-3.png" class="w-8 h-8 inline-block">
    </div>

    <!-- Detail -->
    <div class="border rounded-lg p-4 text-sm text-left space-y-2">
      <div class="flex justify-between"><span>No. Transaksi</span><span>081798973683</span></div>
      <div class="flex justify-between items-center">
        <span>Status</span><span class="bg-orange-500 text-white text-xs px-2 py-1 rounded">Berhasil</span>
      </div>
      <div class="flex justify-between"><span>Jenis Transaksi</span><span>Top Up Koin</span></div>
      <div class="flex justify-between"><span>Nama Pengirim</span><span>Seven Inc</span></div>
      <div class="flex justify-between"><span>Nama Penerima</span><span>Area Kerja</span></div>
      <div class="flex justify-between"><span>Metode Pembayaran</span><span>BCA</span></div>
      <div class="flex justify-between"><span>Tgl/Waktu</span><span>25 Juni 12:30 WIB</span></div>
      <div class="flex justify-between"><span>Jumlah Deposit</span><span>Rp. 100.000</span></div>
      <hr class="border-dashed">
      <div class="flex justify-between font-bold"><span>Total Pembayaran</span><span>Rp. 100.000</span></div>
    </div>

    <!-- Footer -->
    <div class="mt-4">
      <img src="/img/logo_aker.png" class="mx-auto w-10 opacity-80">
      <p class="text-sm text-gray-500 mt-1">Copyright © 2024 areakerja.com</p>
    </div>
  </div>
</div>

<!-- SCRIPT POPUP -->
<script>
  function openPopup(id) {
    const popup = document.getElementById(id);
    popup.classList.remove('hidden');
  }

  function closePopup(id) {
    const popup = document.getElementById(id);
    popup.classList.add('hidden');
  }
</script>

<!-- Animasi Fade -->
<style>
  @keyframes fadeIn {
    from { opacity: 0; transform: scale(0.95); }
    to { opacity: 1; transform: scale(1); }
  }
  .animate-fadeIn {
    animation: fadeIn 0.25s ease-in-out;
  }
</style>

@endsection
