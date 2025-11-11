@extends('publik.layouts.app')

@section('content')
    <!-- Gambar Utama -->
    <div class="relative mt w-200 mb-7">
        <img 
            src="{{ ($header && $header->is_active && $header->image) 
                ? asset('storage/' . $header->image) 
                : asset('img/dafdat.jpg') }}" 
            alt="Header"
            class="img-fluid w-full h-80 object-cover rounded-2 shadow">
    </div>

    <!-- Kategori / Navigasi -->
    <div class="flex gap-4 mt-4 ml-2">
        <a href="{{ route('publik.tips.tipsKerja') }}"
            class="px-6 py-2 rounded-full border border-black font-medium 
        {{ request()->routeIs('publik.tips.tipsKerja') ? 'bg-orange-500 text-white border-orange-500' : 'bg-white text-black' }}">
            Tips
        </a>
        <a href="{{ route('publik.tips.topnews') }}"
            class="px-6 py-2 rounded-full border border-black font-medium 
        {{ request()->routeIs('publik.tips.topnews') ? 'bg-orange-500 text-white border-orange-500' : 'bg-white text-black' }}">
            Top News
        </a>
    </div>

    <!-- Judul Utama + Meta -->
    <div class="px-6 py-6">
        <h1 class="text-3xl font-bold mb-4">Top News</h1>

        <!-- List Top News -->
        <div class="w-full px-4 py-12 mb-20">
            <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-4 gap-6">

                @forelse ($topnews as $news)
                    <div
                        class="bg-white shadow-lg rounded-lg overflow-hidden 
                            transform transition duration-300 
                            hover:-translate-y-2 hover:shadow-2xl">

                        <!-- Gambar -->
                        <a href="{{ route('publik.tips.show', $news->id) }}">
                            <img src="{{ $news->image ? asset('storage/' . $news->image) : asset('img/default.jpg') }}" 
                                 alt="{{ $news->title }}" 
                                 class="w-full h-40 object-cover">
                        </a>

                        <!-- Konten -->
                        <div class="p-4 flex flex-col h-full">
                            <!-- Brand + tanggal -->
                            <p class="text-orange-600 text-sm font-semibold mb-2">
                                Areakerja.com • {{ \Carbon\Carbon::parse($news->created_at)->translatedFormat('d F Y') }}
                            </p>

                            <!-- Judul -->
                            <a href="{{ route('publik.tips.show', $news->id) }}" class="hover:text-orange-600 transition">
                                <h3 class="font-bold text-base mb-4 flex-grow line-clamp-2">
                                    {{ $news->title }}
                                </h3>
                            </a>

                            <!-- Meta + Action -->
                            <div class="flex items-center justify-between">
                                <span class="text-sm text-gray-500">
                                    Dilihat: {{ $news->views ?? 0 }}x
                                </span>

                                <!-- Tombol Aksi -->
                                <div class="flex items-center gap-3">
                                    <!-- Baca Selengkapnya -->
                                    <a href="{{ route('publik.tips.show', $news->id) }}"
                                        class="flex items-center justify-center w-9 h-9 rounded-full 
                                          bg-orange-500 text-white hover:bg-orange-600 transition">
                                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"
                                            stroke-width="2" stroke="currentColor" class="w-5 h-5">
                                            <path stroke-linecap="round" stroke-linejoin="round"
                                                d="M13 7l5 5m0 0l-5 5m5-5H6" />
                                        </svg>
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>
                @empty
                    <p class="text-center text-gray-500 col-span-4">Belum ada berita top news yang diterbitkan.</p>
                @endforelse

            </div>
        </div>
    </div>
@endsection
