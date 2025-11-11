@extends('perusahaan.layouts.app')
@section('content')

<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Konfirmasi Terima Lamaran</title>
  <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-50 font-sans text-gray-800 mb-10">

  <!-- Container utama -->
  <div class="max-w-3xl mx-auto mt-10 bg-white border border-gray-300 rounded-xl shadow-sm p-8 mb-10">
    <!-- Header -->
    <h1 class="text-base font-bold mb-6">Konfirmasi Terima Lamaran</h1>

    <!-- Konten dua kolom -->
    <div class="flex flex-col md:flex-row items-start md:items-center gap-6">
      <!-- Logo -->
      <div class="md:w-1/3 flex justify-center md:justify-start top-4 left-4">
        <img src="/img/logo_seveninc.webp" alt="Logo Seven Inc" class="w-29">
      </div>

      <!-- Isi teks -->
      <div class="md:w-2/3 leading-relaxed text-sm text-gray-700">
        <h2 class="font-bold text-lg mb-4">Selamat Kepada</h2>

        <p class="font-bold">Jason Statham</p>
        <p>Status : Belum Kerja</p>

        <p class="mt-4">
          Lamaran yang anda ajukan ke lowongan kami pada Divisi Videografi telah kami 
          <span class="text-blue-600 font-semibold">Terima.</span>
        </p>

        <p class="mt-4">Oleh karena itu, kami mengharapkan kehadiran anda pada :</p>

        <div class="mt-3 space-y-1">
          <p><span class="font-semibold">Tanggal</span> : 08 Februari 2023</p>
          <p><span class="font-semibold">Pukul</span> : 09.00</p>
          <p><span class="font-semibold">Tempat</span> : Kantor Seven Inc</p>
          <p><span class="font-semibold">Keperluan</span> : Wawancara Kerja</p>
        </div>

        <p class="mt-4">
          <span class="font-semibold">Catatan</span> :
          Berpakaian sopan, rapi, dengan kemeja putih dengan celana bahan hitam,
          silahkan bawa CV, KTP, ijazah SMA/SMK dan Transkrip Nilai Kuliah, serta dokumen-dokumen
          pendukung lainnya (jika ada).
        </p>

        <p class="mt-6">
          Hormat kami,<br>
          <span class="font-semibold">Seven Inc</span>
        </p>
      </div>
    </div>

    <!-- Footer -->
    <div class="mt-8 text-center">
      <img src="/img/logo_aker.png" alt="AK Footer" class="mx-auto w-14 mb-2">
      <p class="text-xs text-gray-500">Copyright ©2024 akorakerja.com</p>
    </div>

    <!-- Tombol -->
   <div class="flex justify-end gap-4 mt-6">
  <button onclick="history.back()" 
    class="bg-orange-500 hover:bg-orange-600 text-white px-6 py-2 rounded-md text-sm font-medium transition">
    Kembali
  </button>
  <button 
    class="bg-orange-500 hover:bg-orange-600 text-white px-6 py-2 rounded-md text-sm font-medium transition">
    Kirim
  </button>
</div>


</body>
</html>

@endsection