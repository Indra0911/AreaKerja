@extends('perusahaan.layouts.app')

@section('content')
<div class="max-w-5xl mx-auto p-6 bg-white min-h-screen mt-5 mb-5 rounded-2xl shadow-sm">

    <!-- Header Perusahaan -->
    <div class="flex justify-between items-center mb-8 border-b pb-4">
        <div class="flex items-center space-x-4">
            <img src="{{ asset('img/logo_seveninc.webp') }}" alt="Logo" class="w-16 h-16 object-contain rounded-lg">
            <div>
                <h1 class="text-2xl font-semibold text-gray-800">Seven_Inc</h1>
                <p class="text-sm text-gray-600">Jakarta Timur, DKI Jakarta, Indonesia</p>
            </div>
        </div>
<a href="{{ route ('perusahaan.lowongan.detail') }}"
   class="w-20 h-16 flex items-center justify-center border-2 border-orange-500 text-orange-500 
          rounded-lg hover:bg-orange-500 hover:text-white transition-all duration-300 ease-out 
          active:scale-95 shadow-md hover:shadow-xl">
    <span class="text-4xl font-bold">+</span>
</a>

    </div>

    <!-- Filter -->
    <div class="flex justify-end space-x-3 mb-2">
        <select class="border rounded-lg px-3 py-2 focus:ring-2 focus:ring-orange-400 text-sm transition duration-200 ease-in-out">
            <option>Jenis Paket</option>
            <option>Gratis</option>
            <option>Premium</option>
        </select>
        <select class="border rounded-lg px-3 py-2 focus:ring-2 focus:ring-orange-400 text-sm transition duration-200 ease-in-out">
            <option>Jenis Lowongan</option>
            <option>Full Time</option>
            <option>Part Time</option>
            <option>Magang</option>
        </select>
    </div>

    <!-- Judul Section -->
    <h2 class="text-2xl font-bold mb-4 text-gray-800">Lowongan</h2>

    <!-- Daftar Lowongan -->
<div class="space-y-5">
    @for ($i = 0; $i < 5; $i++)
    <div class="border border-gray-500 rounded-xl p-6 flex items-center justify-between bg-white 
                shadow-sm hover:shadow-2xl hover:-translate-y-1 hover:border-orange-300
                transition-all duration-300 ease-out active:scale-[0.98]">

        <div class="flex items-center space-x-6">
            <img src="{{ asset('/img/logo_seveninc.webp') }}" 
                 class="w-16 h-16 object-contain rounded-md transition-transform duration-300 ease-out group-hover:scale-105" 
                 alt="Logo">
            <div>
                <h3 class="text-lg font-semibold text-gray-800">UI/UX Designer - WFO</h3>
                <p class="text-sm text-gray-500">Yogyakarta</p>
                <p class="text-base text-gray-700 font-medium">
                    Rp 6.000.000 - 7.000.000 / bulan
                </p>
            </div>
        </div>

        <span class="text-sm text-gray-500">Aktif 2 jam lalu</span>
    </div>
        @endfor
    </div>

    <!-- Tombol Load More -->
<div class="flex justify-center mt-8">
    <button
        class="px-8 py-3 bg-orange-500 text-white rounded-lg font-medium 
               hover:bg-orange-600 hover:shadow-lg active:shadow-md active:scale-95 
               transition-all duration-300 ease-out shadow-sm">
        Memuat
    </button>
</div>

</div>
@endsection
