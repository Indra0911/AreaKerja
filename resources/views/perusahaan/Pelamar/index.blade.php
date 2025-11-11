@extends('perusahaan.layouts.app')

@section('content')


<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Pelamar</title>
  <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 font-sans">

<div class="relative h-56 overflow-hidden">
  <img 
    src="{{ asset('img/bg_dafdat.jpg') }}" 
    alt="Header"
    class="w-full h-full object-cover object-center"
  />
  <div class="absolute inset-0 bg-black bg-opacity-70 flex flex-col justify-center px-10">
    <h1 class="text-white text-3xl font-bold">Pelamar</h1>
    <p class="text-gray-200">Lihat riwayat lamaran yang masuk ke lowongan anda</p>
  </div>
</div>


  <!-- Wrapper utama -->
<div class="max-w-5xl mx-auto mt-10 relative z-10 space-y-6">

  <!-- Card Detail Lowongan -->
  <div class="bg-white rounded-2xl shadow p-6 flex items-center justify-between mb-6">
    <div class="flex items-center space-x-4">
      <!-- Logo -->
      <img src="{{ asset('img/logo_seveninc.webp') }}" class="w-14 h-14 rounded-md" alt="logo">
      <div>
        <h2 class="text-lg font-semibold">UI/UX Designer - WFO</h2>
        <p class="text-gray-500 text-sm">PT. Merpati Jaya</p>
        <span class="block text-gray-400 text-xs mt-1">Rp. 4.500.000 - Rp. 7.000.000 per bulan</span>
      </div>
    </div>
    <div class="text-right text-gray-400 text-sm">
      Aktif 2 jam lalu
    </div>
  </div>

    <!-- Table Card -->
    <div class="bg-white rounded-xl shadow overflow-hidden">
      <table class="w-full text-left text-sm">
        <thead class="bg-orange-500 text-white border-b">
          <tr>
            <th class="px-6 py-3">Tanggal</th>
            <th class="px-6 py-3">Nama</th>
            <th class="px-6 py-3">CV</th>
            <th class="px-6 py-3">Status</th>
            <th class="px-6 py-3">Waktu</th>
          </tr>
        </thead>
        <tbody class="divide-y text-gray-700">
          <!-- Baris Data -->
          <tr>
            <td class="px-6 py-3">25 Juni 2024</td>
            <td class="px-6 py-3">Bambang Kurnia</td>
            <td class="px-6 py-3">
              <button onclick="openPopup('popupUnduh')"
  class="bg-orange-500 hover:bg-orange-600 active:scale-95 transition-all duration-200
         text-white text-xs px-2 py-2 rounded shadow-sm flex items-center justify-center">
  <i data-feather="download" class="w-4 h-4"></i>
</button>
            </td>
            <td class="px-6 py-3">
  <div class="flex items-center gap-2">
    <!-- Tombol Terima -->
    <a href ="{{ route('perusahaan.Pelamar.terima') }}" 
      class="px-6 py-2 bg-green-600 text-white text-xs font-medium rounded-md border border-green-700
             hover:bg-green-700 hover:scale-105 active:scale-95 transition-all duration-200 shadow-sm">
      Terima
  </a>

    <!-- Tombol Tolak -->
    <button onclick="openPopup('popupTolak')"
      class="px-6 py-2 bg-red-600 text-white text-xs font-medium rounded-md border border-red-700
             hover:bg-red-700 hover:scale-105 active:scale-95 transition-all duration-200 shadow-sm">
      Tolak
    </button>
  </div>
</td>

            <td class="px-6 py-3">30 Hari</td>
          </tr>
          <!-- Ulangi Baris -->
          <tr>
            <td class="px-6 py-3">25 Juni 2024</td>
            <td class="px-6 py-3">Bambang Kurnia</td>
            <td class="px-6 py-3">
              <button
  class="bg-orange-500 hover:bg-orange-600 active:scale-95 transition-all duration-200
         text-white text-xs px-2 py-2 rounded shadow-sm flex items-center justify-center">
  <i data-feather="download" class="w-4 h-4"></i>
</button>
            </td>
            <td class="px-6 py-3">
              <div class="flex items-center gap-2">
                <button
      class="px-6 py-2 bg-gray-600 text-white text-xs font-medium rounded-md border border-gray-700
             hover:bg-gray-700 hover:scale-105 active:scale-95 transition-all duration-200 shadow-sm">
      Menunggu
    </button>
              </div>
            </td>
            <td class="px-6 py-3">30 Hari</td>
          </tr>
        </tbody>
      </table>
    </div>

    <!-- Footer Note -->
    <div class="flex items-center gap-2 mt-2 text-sm text-red-600 px-2">
      <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01M12 5c-3.866 0-7 3.134-7 7s3.134 7 7 7 7-3.134 7-7-3.134-7-7-7z" />
      </svg>
      <p>Informasi pelamar akan hilang dalam waktu 30 hari setelah anda menentukan keputusan.</p>
    </div>

  </div>
  <!-- POPUP KONFIRMASI UNDUH CV -->
<!-- POPUP KONFIRMASI UNDUH CV -->
<div id="popupUnduh" class="fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center hidden z-50">
  <div class="bg-white rounded-xl shadow-lg w-96 text-center p-6 relative">
    <i data-feather="download" class="w-10 h-10 text-orange-500 mx-auto mb-3"></i>
    <h3 class="text-gray-800 font-bold mb-4">Yakin akan mengunduh CV pelamar?</h3>
    <div class="flex justify-center gap-4 mt-4">
      <button 
        onclick="unduhCV()"  
        class="bg-orange-500 hover:bg-orange-600 text-white px-5 py-2 rounded-md transition">
        Unduh
      </button>
      <button 
        onclick="closePopup('popupUnduh')" 
        class="bg-gray-200 hover:bg-gray-300 text-gray-700 px-5 py-2 rounded-md transition">
        Batal
      </button>
    </div>
  </div>
</div>

<!-- POPUP CV BERHASIL DIUNDUH -->
<div id="popupBerhasil" class="fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center hidden z-50">
  <div class="bg-white rounded-xl shadow-lg w-80 text-center p-6 relative">
    <i data-feather="check-circle" class="w-15 h-15 text-orange-500 mx-auto mb-3"></i>
    <h3 class="text-gray-800 font-bold mb-2">CV Berhasil diunduh</h3>

  </div>
</div>

<!-- POPUP KONFIRMASI TOLAK PELAMAR -->
<div id="popupTolak" class="fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center hidden z-50">
  <div class="bg-white rounded-xl shadow-lg w-96 text-center p-6">
    <h3 class="text-lg font-bold text-gray-800 mb-2">Konfirmasi</h3>
    <p class="text-gray-600 text-sm mb-5">Yakin akan menolak pelamar?<br>Pelamar yang ditolak akan terhapus.</p>
    <div class="flex justify-center gap-4">
      <button 
        onclick="closePopup('popupTolak')" 
        class="bg-red-600 hover:bg-red-700 text-white px-5 py-2 rounded-md transition">
        Tolak
      </button>
      <button 
        onclick="closePopup('popupTolak')" 
        class="bg-gray-200 hover:bg-gray-300 text-gray-700 px-5 py-2 rounded-md transition">
        Batal
      </button>
    </div>
  </div>
</div>

<script>
  // Fungsi buka/tutup popup
  function openPopup(id) {
    document.getElementById(id).classList.remove('hidden');
  }

  function closePopup(id) {
    document.getElementById(id).classList.add('hidden');
  }

  // Fungsi saat klik tombol Unduh
  function unduhCV() {
    closePopup('popupUnduh');      // Tutup popup konfirmasi
    openPopup('popupBerhasil');    // Buka popup berhasil

    // Tutup otomatis popup setelah 4 detik
    setTimeout(() => {
      closePopup('popupBerhasil');
    }, 1000);

    // Logika unduh CV (contoh simulasi, sesuaikan dengan aksi nyata)
    // window.location.href = 'url/file-cv.pdf';
  }

  // Aktifkan Feather Icons
  feather.replace();
</script>


</body>
</html>

@endsection