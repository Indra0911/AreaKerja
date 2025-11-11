@extends('publik.layouts.app')

@section('content')
<div class="max-w-6xl mx-auto px-3 py-5" x-data="{ showPopup: false }">
    <!-- Header -->
    <div class="flex justify-between items-center mb-6">
        <h2 class="text-2xl font-bold text-gray-800">Profil Akun</h2>
    </div>

    {{-- BARIS PERTAMA --}}
    <div class="flex items-center gap-6 border-[1.5px] border-orange-500 rounded-lg pb-6 mb-6 p-4">
        <div class="relative inline-block">
            <img src="{{ asset('img/99.jpg') }}" alt="Foto Profil"
                class="w-20 h-20 rounded-full object-cover border">
        
            <!-- Icon Pensil -->
            <button class="absolute bottom-1 right-1 bg-orange-500 p-1 rounded-full shadow hover:bg-orange-600 transition">
                <i data-feather="edit-2" class="w-3 h-3 text-white"></i>
            </button>
        </div>
    
        <!-- Menu Status Pelamar -->
        <div class="mt-3 flex gap-3 text-sm font-medium">
            <button class="px-3 py-1 rounded-lg bg-orange-500 text-white hover:bg-orange-600 transition">
                Pelamar Aktif
            </button>
            <button class="px-3 py-1 rounded-lg border border-orange-500 text-orange-500 hover:bg-orange-500 hover:text-white transition">
                Pelamar Tidak Aktif
            </button>
        </div>

        <div class="flex gap-2">
            <!-- Tombol Upload -->
            <button class="group flex items-center gap-2 px-3 py-1.5 text-sm border border-gray-300 rounded-lg hover:border-orange-500 hover:text-orange-500 transition">
                <i data-feather="upload" class="w-3.5 h-3.5 text-gray-500 group-hover:text-orange-500"></i>
                <span>Upload</span>
            </button>
        
            <!-- Tombol Remove -->
            <button class="group flex items-center gap-2 px-3 py-1.5 text-sm border border-gray-300 rounded-lg hover:border-orange-500 hover:text-orange-500 transition">
                <i data-feather="trash-2" class="w-3.5 h-3.5 text-gray-500 group-hover:text-orange-500"></i>
                <span>Remove</span>
            </button>
        </div>          
        <div class="ml-auto flex gap-3">
            <button class="px-3 py-1.5 bg-orange-500 text-white rounded-lg hover:bg-orange-600">Unduh CV</button>
            <button class="px-3 py-1.5 bg-green-500 text-white rounded-lg hover:bg-green-600">Simpan</button>
        </div>
    </div>






    









<div class="max-w-6xl mx-auto px-6 py-8 mb-20">
    <!-- Header -->
    <div class="flex justify-between items-center mb-6">
        <h2 class="text-base font-semibold text-gray-700 border-b w-full pb-1">Alamat</h2>
    </div>

    <!-- Card Alamat -->
    <div class="flex items-start justify-between">
        <div class="bg-orange-500 text-white p-4 rounded-md w-2/3 shadow">
            <h3 class="font-bold mb-1">Rumah</h3>
            <p class="text-sm leading-5">
                Jl. Mangga dua No. 27 RT/RW 001/003, Kecamatan Mangga, Kota Jakarta Timur, Provinsi DKI Jakarta, 13483
            </p>
            <p class="text-sm mt-2">Belakang Blok M, Gang Kedua</p>

            <button class="mt-3 px-3 py-1 text-sm bg-white text-gray-700 rounded shadow hover:bg-gray-100">
                Edit alamat
            </button>
        </div>

        <!-- Tombol Tambah Alamat -->
        <div>
    <a href="{{ route('profil.pelamar') }}" 
       class="bg-orange-500 text-white text-2xl font-bold rounded-md w-10 h-10 flex items-center justify-center shadow hover:bg-orange-600">
        +
    </a>
</div>

    </div>
</div>

</div
    
@endsection








