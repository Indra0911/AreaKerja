@extends('perusahaan.layouts.app')

@section('content')
<!-- Section Request Data -->
<section class="relative bg-gray-50">
  <!-- Background gambar atas -->
  <div class="relative h-[400px] mb-10">
    <img src="/img/bg_dafdat.jpg"
         alt="background"
         class="absolute inset-0 w-full h-full object-cover opacity-90">
    <div class="relative max-w-6xl mx-auto h-full flex flex-col justify-center px-6">
      <div class="text-left">
        <h1 class="text-4xl md:text-5xl font-bold text-white mb-4">Request Data</h1>
        <p class="text-gray-200 text-lg max-w-xl">
          Temukan daftar nama pekerja, para pekerja yang bermasalah dan buat laporan harian para pekerja
        </p>
      </div>
    </div>
  </div>

  <!-- 3 Card Menu -->
<div class="max-w-6xl mx-auto px-6 mt-10 relative z-50 mb-10">
  <div class="grid grid-cols-1 md:grid-cols-3 gap-8 md:gap-10">

    <!-- Card 1 -->
    <div class="bg-orange-500 rounded-xl shadow-lg text-center p-8 md:p-10">
      <div class="text-white text-6xl mb-6">
        <svg xmlns="http://www.w3.org/2000/svg" class="w-12 h-12 mx-auto" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
          <path d="M3 7h18M3 12h18M3 17h18"/>
        </svg>
      </div>
      <h3 class="text-white text-xl font-bold mb-4">List Pekerja Bermasalah</h3>
      <a href="{{ route('perusahaan.berlangganan.pekber') }}"
         class="mt-4 inline-block bg-white text-orange-500 px-6 py-2.5 rounded-md font-semibold 
                transition-all duration-300 ease-out transform hover:-translate-y-1 
                hover:shadow-[0_6px_20px_rgba(255,255,255,0.4)] active:scale-95">
        Lebih Detail
      </a>
    </div>

    <!-- Card 2 -->
    <div class="bg-orange-500 rounded-xl shadow-lg text-center p-8 md:p-10">
      <div class="text-white text-6xl mb-6">
        <svg xmlns="http://www.w3.org/2000/svg" class="w-12 h-12 mx-auto" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
          <path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-4.35-4.35M11 6a5 5 0 100 10 5 5 0 000-10z" />
        </svg>
      </div>
      <h3 class="text-white text-xl font-bold mb-4">Cari Nama Pekerja</h3>
      <a href="{{ route('perusahaan.berlangganan.napek') }}"
         class="mt-4 inline-block bg-white text-orange-500 px-6 py-2.5 rounded-md font-semibold 
                transition-all duration-300 ease-out transform hover:-translate-y-1 
                hover:shadow-[0_6px_20px_rgba(255,255,255,0.4)] active:scale-95">
        Lebih Detail
      </a>
    </div>

    <!-- Card 3 -->
    <div class="bg-orange-500 rounded-xl shadow-lg text-center p-8 md:p-10">
      <div class="text-white text-6xl mb-6">
        <svg xmlns="http://www.w3.org/2000/svg" class="w-12 h-12 mx-auto" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
          <path stroke-linecap="round" stroke-linejoin="round" d="M9 17v-6h13v6M9 5h13v4H9zM3 3h3v18H3z"/>
        </svg>
      </div>
      <h3 class="text-white text-xl font-bold mb-4">Laporan Harian Pekerja</h3>
      <a href="{{ route('perusahaan.berlangganan.laphar') }}"
         class="mt-4 inline-block bg-white text-orange-500 px-6 py-2.5 rounded-md font-semibold 
                transition-all duration-300 ease-out transform hover:-translate-y-1 
                hover:shadow-[0_6px_20px_rgba(255,255,255,0.4)] active:scale-95">
        Lebih Detail
      </a>
    </div>

  </div>
</div>

</section>
@endsection
