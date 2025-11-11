@extends('perusahaan.layouts.app')

@section('content')
<!-- Section Laporan Pekerja -->
<section class="relative bg-gray-50 pb-20">
  <!-- Background gambar atas -->
  <div class="relative h-[400px]">
    <img src="/img/bg_dafdat.jpg"
         alt="background"
         class="absolute inset-0 w-full h-full object-cover opacity-90">
    <div class="relative max-w-6xl mx-auto h-full flex flex-col justify-center px-6">
      <div class="text-left">
        <h1 class="text-4xl md:text-5xl font-bold text-white mb-4">Laporan Pekerja</h1>
        <p class="text-gray-200 text-lg max-w-xl">
          Area Kerja Membantu perusahaan jika menemukan yang melanggar peraturan kantor atau melakukan tindakan kriminal.
        </p>
      </div>
    </div>
  </div>

  <!-- Form Laporan -->
  <div class="max-w-2xl mx-auto px-6 mt-5 relative z-5 mb-4">
    <div class="bg-white rounded-xl shadow-xl border border-gray-200 p-8">
      <h3 class="text-xl font-bold text-gray-800 mb-4">Laporan Pekerja</h3>

      <!-- Form -->
      <form action="#" method="POST" enctype="multipart/form-data" class="space-y-6">
        @csrf

        <!-- Nama Pekerja -->
        <div>
          <label for="nama" class="block text-sm font-medium text-gray-700 mb-1">Nama Pekerja</label>
          <input type="text" name="nama" id="nama"
                 class="w-full border border-gray-300 rounded-md px-4 py-2 focus:ring-orange-500 focus:border-orange-500">
        </div>

        <!-- Gender -->
        <div>
          <span class="block text-sm font-medium text-gray-700 mb-1">Gender</span>
          <div class="flex items-center space-x-6">
            <label class="flex items-center space-x-2">
              <input type="radio" name="gender" value="Laki-Laki" class="text-orange-500 focus:ring-orange-500">
              <span>Laki-Laki</span>
            </label>
            <label class="flex items-center space-x-2">
              <input type="radio" name="gender" value="Perempuan" class="text-orange-500 focus:ring-orange-500">
              <span>Perempuan</span>
            </label>
          </div>
        </div>

        <!-- Upload Bukti Pendukung -->
        <div>
          <label for="bukti" class="block text-sm font-medium text-gray-700 mb-1">Upload Bukti Pendukung</label>
          <input type="file" name="bukti" id="bukti"
                 class="w-full border border-gray-300 rounded-md px-4 py-2 focus:ring-orange-500 focus:border-orange-500">
          <p class="text-xs text-gray-500 mt-1">Contoh: dokumen .pdf/.jpeg/.jpg/.png</p>
        </div>

        <!-- Alasan Pelaporan -->
        <div>
          <label for="alasan" class="block text-sm font-medium text-gray-700 mb-1">Alasan Pelaporan</label>
          <textarea name="alasan" id="alasan" rows="4"
                    placeholder="Contoh: nama pekerja diketahui tepat waktu, dan sering bolos kerja"
                    class="w-full border border-gray-300 rounded-md px-4 py-2 focus:ring-orange-500 focus:border-orange-500"></textarea>
        </div>

        <!-- Tombol Submit -->
        <div class="text-center">
          <button type="submit"
                  class="relative bg-orange-500 text-white px-10 py-3 rounded-md font-semibold
                         transition-all duration-300 ease-out transform hover:-translate-y-1
                         hover:shadow-[0_8px_20px_rgba(255,140,0,0.5)]
                         active:scale-95 active:shadow-[0_4px_10px_rgba(255,140,0,0.4)]
                         focus:outline-none focus:ring-4 focus:ring-orange-300">
            Simpan
          </button>
        </div>
      </form>
    </div>
  </div>
</section>
@endsection
