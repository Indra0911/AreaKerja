@extends('superadmin.layouts.app')

@section('content')
    <!-- Header -->
    @include('superadmin.layouts.header', ['title' => 'Daftar Kandidat'])

    <div class="min-h-screen bg-gray-100 mt-6 p-6 flex flex-col items-center">

        <!-- Card Form -->
        <div class="relative bg-orange-500 rounded-lg shadow-lg shadow-gray-400 w-full max-w-5xl p-10">
            <!-- Tombol X di pojok kanan atas -->
            <a href="{{ route('sa.cadat.index') }}"
                class="absolute top-4 right-4 text-white text-xl font-bold hover:text-gray-200">×</a>

            <form id="form" action="{{ route('sa.cadat.store') }}" method="POST" enctype="multipart/form-data" class="space-y-6">
                @csrf
                
                <div class="flex items-center space-x-8">
                    <!-- Foto placeholder dengan input file -->
                    <div class="relative w-24 h-24 rounded-full bg-white flex items-center justify-center overflow-hidden">
                        <img id="preview-foto" src="{{ asset('img/non-profil.jpg') }}" alt="Foto" class="object-cover w-full h-full">
                        <label for="img_profile" class="absolute inset-0 flex items-center justify-center bg-black bg-opacity-50 opacity-0 hover:opacity-100 transition-opacity cursor-pointer rounded-full">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-8 w-8 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 9a2 2 0 012-2h.93a2 2 0 001.664-.89l.812-1.22A2 2 0 0110.07 4h3.86a2 2 0 011.664.89l.812 1.22A2 2 0 0018.07 7H19a2 2 0 012 2v9a2 2 0 01-2 2H5a2 2 0 01-2-2V9z" />
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 13a3 3 0 11-6 0 3 3 0 016 0z" />
                            </svg>
                        </label>
                        <input type="file" id="img_profile" name="img_profile" class="hidden" accept="image/*" />
                    </div>
                    
                    <!-- Input Nama -->
                    <input type="text" name="nama_pelamar" placeholder="Masukkan Nama" required
                        class="flex-1 rounded-md px-4 py-2 text-gray-700 placeholder-gray-400 focus:outline-none focus:ring-2 focus:ring-white focus:ring-opacity-50" />
                </div>
            
                <!-- Form inputs grid -->
                <div class="grid grid-cols-3 gap-6 text-white text-sm">
                    <div>
                        <label for="divisi" class="block mb-1 font-semibold">Divisi</label>
                        <select id="divisi" name="divisi" required class="w-full rounded-md px-3 py-2 text-gray-700">
                            <option value="" disabled selected>Divisi</option>
                            <option value="programmer">Programmer</option>
                            <option value="designer">Designer</option>
                            <option value="manager">Manager</option>
                        </select>
                    </div>
            
                    <div>
                        <label for="mulai_pelatihan" class="block mb-1 font-semibold">Mulai Pelatihan</label>
                        <input type="date" id="mulai_pelatihan" name="mulai_pelatihan" required
                            class="w-full rounded-md px-3 py-2 text-gray-700" />
                    </div>
            
                    <div>
                        <label for="selesai_pelatihan" class="block mb-1 font-semibold">Selesai Pelatihan</label>
                        <input type="date" id="selesai_pelatihan" name="selesai_pelatihan" required
                            class="w-full rounded-md px-3 py-2 text-gray-700" />
                    </div>
                </div>
            </form>
            
            <!-- Buttons -->
            <div class="mt-8 w-full max-w-sm flex space-x-4">
                <button type="submit" form="form"
                    class="flex-1 bg-green-600 text-white py-2 rounded-lg font-semibold hover:bg-green-700 transition shadow text-sm">
                    Simpan
                </button>
                <a href="{{ route('sa.cadat.index') }}"
                    class="flex-1 bg-red-600 text-white text-center py-2 rounded-lg hover:bg-red-700 transition font-semibold shadow text-sm">
                    Kembali
                </a>
            </div>
        </div>

    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const imgProfile = document.getElementById('img_profile');
            const previewFoto = document.getElementById('preview-foto');
            
            imgProfile.addEventListener('change', function(e) {
                if (e.target.files && e.target.files[0]) {
                    const reader = new FileReader();
                    
                    reader.onload = function(e) {
                        previewFoto.src = e.target.result;
                    }
                    
                    reader.readAsDataURL(e.target.files[0]);
                }
            });
        });
    </script>
@endsection