@extends('admin.layouts.app')
@section('content')
    <!-- Header -->
    @include('admin.layouts.header', ['title' => 'Data Talent Hunter'])

    <div class="max-w-7xl mx-auto bg-white rounded-lg shadow-md border border-gray-500 p-6 mt-6">
        <!-- Header -->
        <div class="flex w-full items-center justify-between shadow-md border border-gray-500 rounded-xl pb-4 mb-4">
            <!-- Logo -->
            <div class="flex items-center">
                <img src="{{ asset('img/logo_seveninc.webp') }}" alt="Logo" class="h-40 w-40">
            </div>

            <!-- Nama Perusahaan -->
            <h1 class="font-bold text-3xl text-center flex-1">SEVEN INC</h1>

            <!-- Spacer untuk balance -->
            <div class="w-12"></div>
        </div>

        <!-- Deskripsi -->
        <div class="mb-4">
            <h2 class="font-semibold">Deskripsi</h2>
            <p class="text-sm text-red-500">Perusahaan Belum Menyelesaikan Bagian Ini</p>
        </div>

        <!-- Culture -->
        <div class="mb-4">
            <h2 class="font-semibold">Culture Perusahaan</h2>
            <p class="text-sm text-red-500">Perusahaan Belum Menyelesaikan Bagian Ini</p>
        </div>

        <!-- Alamat -->
        <div class="mb-4">
            <h2 class="font-semibold">Alamat Perusahaan</h2>
            <p class="text-sm text-gray-700">
                Ngrajinan, Kraguman, Jogonalan, Klaten, Jawa Tengah 57452
            </p>
        </div>

        <!-- Kriteria Kandidat -->
        <div class="mb-4">
            <h2 class="font-semibold">Kriteria Kandidat</h2>
            <div class="text-sm text-gray-700 space-y-1">
                <p><span class="font-medium">Posisi yang dibutuhkan</span> : Front-End Developer</p>
                <p><span class="font-medium">Jenis Kelamin</span> : Laki-Laki</p>
                <p><span class="font-medium">Kisaran Gaji</span> : Rp 4.500.000 sampai Rp 6.500.000</p>
                <p><span class="font-medium">Detail Tambahan</span> : Memiliki pengalaman lebih dari 1 tahun</p>
            </div>
        </div>
    </div>
@endsection
