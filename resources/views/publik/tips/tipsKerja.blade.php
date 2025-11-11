@extends('publik.layouts.app')

@section('content')
    <!-- Gambar utama -->
    <div class="relative mt w-200 mb-7">
        <img src="{{ $header && $header->is_active && $header->image
            ? asset('storage/' . $header->image)
            : asset('img/dafdat.jpg') }}"
            alt="Header" class="img-fluid w-full h-80 object-cover rounded-2 shadow">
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

    <!-- Konten Artikel -->
    <div class="w-full px-6 md:px-20 lg:px-40 py-8">
        @foreach ($artikel as $a)
            <!-- Judul -->
            <h1 class="text-3xl font-bold mb-4">
                {{ $a->title }}
            </h1>

            <!-- Meta -->
            <div class="flex items-center justify-between text-sm text-gray-500 mb-6">
                <div>
                    <span class="font-semibold text-orange-600">areakerja.com</span> ·
                    <span>{{ date('d M Y') }}</span>
                </div>

                <!-- Icon Baca Selengkapnya + Share -->
                <div class="flex items-center gap-4">
                    <!-- Baca Selengkapnya -->
                    <a href="{{ route('publik.tips.topnews') }}"
                        class="flex items-center justify-center w-9 h-9 rounded-full bg-orange-500 text-white hover:bg-orange-600 transition">
                        <i class="fas fa-arrow-right"></i>
                    </a>
                    <!-- Share -->
                    <div class="relative inline-block">
                        {{-- Tombol Share --}}
                        <button id="shareBtn"
                            class="flex items-center justify-center w-10 h-10 rounded-full border border-gray-400 text-gray-600 hover:text-orange-500 hover:border-orange-500 transition">
                            <i class="fas fa-share-alt text-lg"></i>
                        </button>

                        {{-- Popup Share --}}
                        <div id="shareMenu"
                            class="hidden absolute mt-2 right-0 bg-white shadow-lg rounded-xl p-3 w-48 z-50">
                            <p class="text-gray-700 font-semibold text-sm mb-2">Bagikan ke:</p>
                            <div class="grid grid-cols-4 gap-3 text-center">
                                <a href="https://api.whatsapp.com/send?text={{ urlencode(request()->fullUrl()) }}"
                                    target="_blank" class="text-green-500 hover:scale-110 transition">
                                    <i class="fab fa-whatsapp text-2xl"></i>
                                </a>
                                <a href="https://www.facebook.com/sharer/sharer.php?u={{ urlencode(request()->fullUrl()) }}"
                                    target="_blank" class="text-blue-600 hover:scale-110 transition">
                                    <i class="fab fa-facebook text-2xl"></i>
                                </a>
                                <a href="https://twitter.com/intent/tweet?url={{ urlencode(request()->fullUrl()) }}"
                                    target="_blank" class="text-sky-500 hover:scale-110 transition">
                                    <i class="fab fa-twitter text-2xl"></i>
                                </a>
                                <a href="https://www.linkedin.com/sharing/share-offsite/?url={{ urlencode(request()->fullUrl()) }}"
                                    target="_blank" class="text-blue-700 hover:scale-110 transition">
                                    <i class="fab fa-linkedin text-2xl"></i>
                                </a>
                            </div>
                        </div>
                    </div>

                    <script>
                        const shareBtn = document.getElementById("shareBtn");
                        const shareMenu = document.getElementById("shareMenu");

                        shareBtn.addEventListener("click", (e) => {
                            e.stopPropagation(); // cegah langsung ketutup
                            shareMenu.classList.toggle("hidden");
                        });

                        // Klik di luar -> tutup popup
                        document.addEventListener("click", (e) => {
                            if (!shareMenu.contains(e.target) && !shareBtn.contains(e.target)) {
                                shareMenu.classList.add("hidden");
                            }
                        });
                    </script>

                </div>
            </div>

            <!-- Artikel -->
            <div class="mb-4">
                <span>
                    {!! $a->content !!}
                </span>
            </div>
        @endforeach
    </div>>
@endsection
