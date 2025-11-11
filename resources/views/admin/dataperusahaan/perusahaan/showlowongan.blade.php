@extends('admin.layouts.app')
@section('content')
    <!-- Header -->
    @include('admin.layouts.header', ['title' => 'Data perusahaan'])

    <div class="max-w-7xl mx-auto bg-white rounded-lg shadow-md border border-gray-500 p-6 mt-6">
        <!-- Header -->
        <div class="flex w-full items-center justify-between shadow-md border border-gray-500 rounded-xl pb-4 mb-4">
            <!-- Logo -->
            <div class="flex items-center">
                <img src="{{ $lowongan->perusahaan->img_profile == 'blank.png' ? asset('img/blank.png') : asset('storage/' . $lowongan->perusahaan->img_profile) }}"
                    alt="Logo" class="h-40 w-40">
            </div>

            <!-- Nama Perusahaan -->
            <h1 class="font-bold text-3xl text-center flex-1">{{ $lowongan->nama }}</h1>

            <!-- Spacer untuk balance -->
            <div class="w-12"></div>
        </div>

        <!-- Detail Lowonan -->
        <div class="mb-4">
            <h2 class="font-semibold text-2xl">Detail Lowongan</h2>
        </div>

        <!-- Gaji -->
        <div class="mb-4">
            <h2 class="font-semibold text-2xl mb-2">Gaji</h2>
            <p class="text-md text-gray-700">
                @if ($lowongan->gaji_awal && $lowongan->gaji_akhir)
                    Rp. {{ number_format($lowongan->gaji_awal, 0, ',', '.') }} - Rp.
                    {{ number_format($lowongan->gaji_akhir, 0, ',', '.') }} / {{ $lowongan->label_gaji }}
                @else
                    Negotiable
                @endif
            </p>
        </div>

        <!-- Jenis Lowongan -->
        <div class="mb-4">
            <h2 class="font-semibold text-2xl mb-2">Jenis Lowongan</h2>
            <p class="text-md text-gray-700">
                @if ($lowongan->jenis == 'fulltime')
                    Full Time
                @elseif($lowongan->jenis == 'parttime')
                    Part Time
                @elseif($lowongan->jenis == 'freelance')
                    Freelance
                @elseif($lowongan->jenis == 'internship')
                    Magang
                @else
                    -
                @endif
            </p>
        </div>

        <!-- Deskripsi Pekerjaan -->
        <div class="mb-4">
            <h2 class="font-semibold text-2xl mb-2">Deskripsi Pekerjaan</h2>
            <ul class="list-disc list-inside text-md text-gray-700">
                @if ($lowongan->deskripsi)
                    @foreach (explode("\n", $lowongan->deskripsi) as $item)
                        <p class="mb-2">{{ $item }}</p>
                    @endforeach
                @else
                    <p>-</p>
                @endif
            </ul>
        </div>

        <!-- Syarat Pekerjaan -->
        <div class="mb-4">
            <h2 class="font-semibold text-2xl mb-2">Syarat Pekerjaan</h2>
            <ul class="list-disc list-inside text-md text-gray-700">
                <li><strong>Pendidikan:</strong> {{ $lowongan->pendidikan ?: '-' }}</li>
                <li><strong>Jurusan:</strong> {{ $lowongan->jurusan ?: '-' }}</li>
                <li><strong>Gender:</strong> {{ $lowongan->gender ?: '-' }}</li>
                <li><strong>Umur:</strong>
                    @if ($lowongan->umur_min && $lowongan->umur_max)
                        {{ $lowongan->umur_min }} - {{ $lowongan->umur_max }} tahun
                    @else
                        -
                    @endif
                </li>
            </ul>
        </div>

        <!-- Aktivitas Lowongan -->
        <div class="mb-4">
            <h2 class="font-semibold text-2xl mb-2">Aktivitas Lowongan</h2>
            <p class="text-md text-gray-700">
                Lowongan dipasang {{ $lowongan->created_at->diffForHumans() }}
            </p>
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
                <a href="{{ route('admin.dataperusahaan.perusahaan.detail', -$lowongan->id) }}"
                    class="bg-gray-700 w-64 block text-center text-white px-6 py-2 rounded-md hover:bg-gray-600">
                    Kembali
                </a>
            </div>
        </div>
    </div>
@endsection
