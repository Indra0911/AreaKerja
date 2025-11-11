@extends('admin.layouts.app')
@section('content')
    <!-- Header -->
    @include('admin.layouts.header', ['title' => 'Data Perusahaan'])

    <div class="max-w-7xl mx-auto bg-white rounded-lg shadow-md border border-gray-500 p-6 mt-6">
        <!-- Header -->
        <div class="flex w-full items-center justify-between shadow-md border border-gray-500 rounded-xl pb-4 mb-4">
            <!-- Logo -->
            <div class="flex items-center">
                 <img src="{{ $perusahaan->img_profile == 'blank.png'
                    ? asset('img/blank.png')
                    : asset('storage/' . $perusahaan->img_profile) }}"
                    alt="Logo Perusahaan" class="object-contain w-40 h-40">
            </div>

            <!-- Nama Perusahaan -->
            <h1 class="font-bold text-3xl text-center flex-1">{{ $perusahaan->namaPerusahaan }}</h1>

            <!-- Spacer untuk balance -->
            <div class="w-12"></div>
        </div>

        <!-- Deskripsi -->
        <div class="mb-4">
            <h2 class="font-semibold text-2xl">Deskripsi</h2>
            <p class="text-md text-gray-700">
                {{ $perusahaan->deskripsi ?: '-' }}
            </p>
        </div>

        <!-- Visi -->
        <div class="mb-4">
            <h2 class="font-semibold text-2xl">Visi</h2>
            <ul class="list-disc list-inside text-md text-gray-700">
                <li>{{ $perusahaan->visi ?: '-' }}</li>
            </ul>
        </div>

        <!-- Misi -->
        <div class="mb-4">
            <h2 class="font-semibold text-2xl">Misi</h2>
            <ul class="list-disc list-inside text-md text-gray-700">
                @if ($perusahaan->misi)
                    @foreach (explode("\n", $perusahaan->misi) as $misi)
                        <li>{{ $misi }}</li>
                    @endforeach
                @else
                    <li>-</li>
                @endif
            </ul>
        </div>

        <!-- Data Perusahaan -->
        <div class="mb-4">
            <h2 class="font-semibold text-2xl">Data Perusahaan</h2>
            <div class="text-md text-gray-700 space-y-1">
                <p><span class="font-medium">User ID :</span> {{ $perusahaan->id }}</p>
                <p><span class="font-medium">Username :</span> {{ optional($perusahaan->user)->username ?? '-' }}</p>
                <p><span class="font-medium">Email :</span> {{ optional($perusahaan->user)->email ?? '-' }}</p>
                <p><span class="font-medium">Kota/Kab :</span> -</p>
                <p><span class="font-medium">Nama Perusahaan :</span> {{ $perusahaan->namaPerusahaan }}</p>
                <p><span class="font-medium">Legalitas :</span> {{ $perusahaan->legalitas ?: '-' }}</p>
            </div>
        </div>

        <!-- Kontak -->
        <div class="mb-4">
            <h2 class="font-semibold text-2xl">Kontak</h2>
            <div class="text-md text-gray-700 space-y-1">
                <p><span class="font-medium">Phone :</span> {{ $perusahaan->teleponPerusahaan ?: '-' }}</p>
                <p><span class="font-medium">Whatsapp :</span> {{ $perusahaan->whatsapp ?: '-' }}</p>
            </div>
        </div>

        <!-- Lowongan -->
        <div class="mb-4">
            <h2 class="font-semibold text-2xl">Lowongan</h2>
            @if (isset($perusahaan->lowongans) && $perusahaan->lowongans->count() > 0)
                <div class="space-y-4">
                    @foreach ($perusahaan->lowongans as $lowongan)
                        <div class="p-4 bg-white shadow rounded-md border">
                            <a href="{{ route('admin.dataperusahaan.perusahaan.lowongan.show', $lowongan->id) }}"
                                class="text-lg text-blue-600 font-medium hover:underline">
                                {{ $lowongan->nama }}
                            </a>
                            <div class="text-sm text-gray-600 mt-1">
                                📍 {{ $lowongan->alamat ?? '-' }} <br>
                                ⏱️ Diposting {{ $lowongan->created_at->diffForHumans() }}
                            </div>
                        </div>
                    @endforeach
                </div>
            @else
                <p class="text-gray-500">Belum ada lowongan</p>
            @endif
        </div>
    </div>

    <!-- Tombol Aksi -->
    <div class="max-w-5xl mx-auto">
        <div class="flex flex-col items-center mt-6">
            <div class="mt-4">
                <button class="bg-gray-700 w-64 text-white px-6 py-2 rounded-md hover:bg-gray-800">
                    Jadikan Rekomendasi
                </button>
            </div>
            <div class="mt-4">
                <a href="{{ route('admin.dataperusahaan.perusahaan.index') }}"
                class="bg-gray-700 w-64 block text-center text-white px-6 py-2 rounded-md hover:bg-gray-600">
                    Kembali
                </a>
            </div>
        </div>
    </div>
@endsection
