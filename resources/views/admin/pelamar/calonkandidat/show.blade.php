@extends('admin.layouts.app')
@section('content')
    <!-- Header -->
    @include('admin.layouts.header', ['title' => 'Data Calon kandidat'])

    <div class="mt-6">
        <div class="bg-gray-600 p-8 rounded-xl shadow-xl">
            <div class="flex items-center ml-12 p-6 gap-6 rounded-md">
                <!-- Foto Profil -->
                <img src="{{ asset('img/99.jpg') }}" alt="Foto Profil" class="w-40 h-40 ml-5 rounded-full">

                <!-- Nama -->
                <span class="text-5xl ml-3 font-bold text-white">
                    Ariefin Cahya Nugroho
                </span>
            </div>

            <div class="flex justify-between p-8 mt-4">
                <div class="flex flex-col text-white text-3xl">
                    <span class="font-semibold">Divisi</span>
                    <span class="font-mibold">Programer</span>
                </div>
                <div class="flex flex-col text-white text-3xl">
                    <span class="font-semibold">Mulai Pelatihan</span>
                    <span class="font-semibold">20 oktober 2023</span>
                </div>
                <div class="flex flex-col text-white text-3xl">
                    <span class="font-semibold">Selesai Pelatihan</span>
                    <span class="font-semibold">20 Desemer 2023</span>
                </div>
            </div>
        </div>

        <div class="mt-6">
            <div class="flex flex-col items-center space-y-4 mt-6">
                <!-- Tombol Lulus -->
                <button class="w-80 text-2xl bg-green-600 text-white font-semibold py-2 rounded-md shadow-md hover:bg-green-700">
                    Lulus
                </button>

                <!-- Tombol Gugur -->
                <button class="w-80 text-2xl bg-red-600 text-white font-semibold py-2 rounded-md shadow-md hover:bg-red-700">
                    Gugur
                </button>
            </div>

        </div>
    </div>
@endsection
