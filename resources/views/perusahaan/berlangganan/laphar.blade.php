@extends('perusahaan.layouts.app')

@section('content')
<section class="bg-white py-16">
  <div class="w-full px-6 text-left">
    <!-- Judul -->
    <div class="inline-block bg-orange-500 text-white font-semibold px-6 py-2 rounded-md mb-6">
      Cari Nama Pekerja
    </div>

    <!-- Deskripsi -->
    <p class="text-gray-700 mb-12">
      Area kerja menyediakan akses ke daftar pekerja memiliki masalah di perusahaan sebelumnya.
    </p>

    <!-- Card Customer Service -->
    <div class="flex flex-col items-start mt-8"> <!-- Tambahkan mt-8 di sini -->
      <!-- Icon + Text -->
      <div class="flex items-center gap-4">
        <div class="border-2 border-orange-500 rounded-md p-4">
          <i class="fa-solid fa-headset text-orange-500 text-3xl"></i>
        </div>
        <div class="text-left">
          <h3 class="text-xl font-bold text-gray-800">Customer Service</h3>
        </div>
      </div>

      <!-- Tombol -->
      <a href="{{ route ('perusahaan.berlangganan.laporan1') }}"
         class="mt-6 bg-orange-500 text-white px-8 py-2 rounded-md font-semibold hover:bg-orange-600">
        Hubungi
      </a>
    </div>
  </div>
</section>
@endsection
