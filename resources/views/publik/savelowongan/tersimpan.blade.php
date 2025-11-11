@extends('publik.layouts.app')

@section('content')
    <!-- Hero Section Rekrut Saya -->
    <div class="relative">
        <!-- Gambar Background -->
        <img src="{{ asset('img/BG99.avif') }}" 
             alt="Rekrut Saya" 
             class="w-full h-80 object-cover">

        <!-- Overlay -->
        <div class="absolute inset-0 bg-black/40"></div>

        <!-- Teks -->
        <div class="absolute inset-0 flex flex-col items-start justify-center px-8">
            <h1 class="text-3xl md:text-4xl font-bold text-white">Rekrut Saya</h1>
            <p class="text-white text-lg mt-2 max-w-xl">
                CV anda sudah terdaftar. Perusahaan impian anda akan segera merekrut anda
            </p>
        </div>
    </div>

    <!-- DATA LOWONGAN TERSIMPAN -->
    <div class="max-w-4xl mx-auto py-8 space-y-4">
        
        <div class="space-y-4">
            @for ($i = 0; $i < 5; $i++)
                <a href="{{ route('publik.savelowongan.lainnya') }}" 
                   class="block bg-white rounded-lg shadow-md p-4 flex items-start justify-between hover:shadow-lg transition">
                    <div class="flex items-start space-x-3">
                        <img src="{{ asset('img/logo_sevenInc.webp') }}" alt="Logo" class="w-12 h-12 object-contain">
                        <div>
                            <p class="text-sm text-gray-500">Seven Inc</p>
                            <h2 class="text-lg font-semibold text-blue-600">UI UX Designer – WFO</h2>
                            <p class="text-gray-600 text-sm">Yogyakarta</p>
                            <span class="inline-block mt-2 text-sm bg-gray-100 text-gray-700 px-3 py-1 rounded">
                                Rp. 4.500.000 – Rp. 7.000.000 per bulan
                            </span>
                        </div>
                    </div>
                    <div class="text-sm text-gray-500">Aktif 2 jam lalu</div>
                </a>
            @endfor
        </div>        
        

    </div>
@endsection
