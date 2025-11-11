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

    <!-- Tabs -->
    <div class="border-b-2 border-orange-500 mb-6 w-full">
        <span class="px-6 py-2 text-orange-500 font-medium inline-block">Alamat</span>
    </div>
    
    <!-- Form Alamat -->
    <form class="space-y-4" @submit.prevent="showPopup = true">
        <div>
            <label class="block text-sm font-medium">Label Alamat</label>
            <input type="text" class="w-full border rounded-lg p-2 mt-1">
        </div>

        <div>
            <label class="block text-sm font-medium">Alamat Lengkap</label>
            <input type="text" class="w-full border rounded-lg p-2 mt-1">
        </div>

        <div>
            <label class="block text-sm font-medium">Kecamatan</label>
            <input type="text" class="w-full border rounded-lg p-2 mt-1">
        </div>

        <div>
            <label class="block text-sm font-medium">Kota</label>
            <input type="text" class="w-full border rounded-lg p-2 mt-1">
        </div>

        <div>
            <label class="block text-sm font-medium">Provinsi</label>
            <input type="text" class="w-full border rounded-lg p-2 mt-1">
        </div>

        <div>
            <label class="block text-sm font-medium">Detail Lainnya</label>
            <input type="text" placeholder="Contoh: Blok/RT/RW" class="w-full border rounded-lg p-2 mt-1">
        </div>

        <div>
            <label class="block text-sm font-medium">Kode Pos</label>
            <input type="text" class="w-full border rounded-lg p-2 mt-1">
        </div>

        <div class="pt-4 flex justify-center ">
            <button type="submit" class="px-6 py-2 bg-orange-500 text-white rounded-lg hover:bg-orange-600 mb-12">Simpan</button>
        </div>
    </form>

    <!-- POPUP -->
    <div x-cloak
         x-show="showPopup" 
         class="fixed inset-0 flex items-center justify-center bg-black bg-opacity-50 z-50"
         x-transition>
        <div class="bg-white rounded-xl shadow-lg p-6 max-w-sm text-center">
            
            <h3 class="text-lg font-semibold mb-2">Alamat Anda Berhasil Disimpan!</h3>
            <p class="text-sm text-gray-600 mb-4">Data yang disimpan otomatis akan terupdate di profil anda.</p>
            <img src="{{ asset('icon/berhasil.png') }}" alt="Success" class="w-28 mx-auto mb-4">
            <!-- Tombol jadi link -->
            <a href="{{ route('profil.show') }}" 
               class="px-6 py-2 bg-orange-500 text-white rounded-lg hover:bg-orange-600 inline-block">
                Selesai
            </a>
        </div>
    </div>
</div>

<!-- Tambahkan style ini -->
<style>
    [x-cloak] { display: none !important; }
</style>
@endsection
