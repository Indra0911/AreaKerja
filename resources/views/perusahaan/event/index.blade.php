@extends('perusahaan.layouts.app')

@section('content')
<div class="font-sans bg-gray-100 min-h-screen py-8">
    <div class="container mx-auto px-4 space-y-8">
        
        <!-- Event Card 1 -->
        <div>
            <p class="text-sm text-gray-500 mb-2">7 Juli 2023</p>
            <div class="relative rounded-xl overflow-hidden shadow-lg">
                <!-- Gambar -->
                <img src="/img/bg_dafdat.jpg" 
                     alt="Seminar"
                     class="w-full h-64 md:h-72 object-cover">
                <!-- Overlay Konten -->
                <di class="absolute inset-0 bg-black bg-opacity-50 p-6 flex flex-col justify-end">
                    <h2 class="text-white text-2xl font-bold mb-2">Seminar Kerja</h2>
                    <p class="text-gray-200 text-sm mb-4 leading-relaxed">
                        Seminar pekerja adalah acara yang dirancang untuk memberikan wawasan, 
                        pelatihan, atau informasi terbaru kepada para profesional atau pekerja
                    </p>
                    <a href="{{ route('perusahaan.event.daftar') }}" class="self-start bg-orange-500 hover:bg-orange-600 text-white px-5 py-2 rounded-md shadow text-center">
                        Daftar
                    </a>
                </di>
            </div>
        </div>

        <!-- Event Card 2 -->
        <div>
            <p class="text-sm text-gray-500 mb-2">7 Juli 2023</p>
            <div class="relative rounded-xl overflow-hidden shadow-lg">
                <!-- Gambar -->
                <img src="/img/bg_dafdat.jpg" 
                     alt="Job Fair"
                     class="w-full h-64 md:h-72 object-cover">
                <!-- Overlay Konten -->
                <div class="absolute inset-0 bg-black bg-opacity-50 p-6 flex flex-col justify-end">
                    <h2 class="text-white text-2xl font-bold mb-2">Job Fair</h2>
                    <p class="text-gray-200 text-sm mb-4 leading-relaxed">
                        Job fair adalah acara di mana perusahaan dan organisasi berkumpul 
                        untuk merekrut calon karyawan
                    </p>
                    <button class="self-start bg-orange-500 hover:bg-orange-600 text-white px-5 py-2 rounded-md shadow">
                        Daftar
                    </button>
                </div>
            </div>
        </div>

    </div>
</div>
@endsection
