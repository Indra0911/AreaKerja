@extends('publik.layouts.app')

@section('content')
    <!-- Gambar Header -->
    @if ($tip->image)
        <div class="mb-6">
            <img src="{{ asset('storage/' . $tip->image) }}" alt="{{ $tip->title }}"
                class="rounded w-full h-80 object-cover shadow">
        </div>
    @endif

    <!-- Konten Artikel -->
    <div class="w-full px-6 md:px-20 lg:px-40 py-8">
        <!-- Judul -->
        <h1 class="text-3xl font-bold mb-4">
            {{ $tip->title }}
        </h1>

        <!-- Meta -->
        <div class="flex items-center justify-between text-sm text-gray-500 mb-6">
            <div>
                <span class="font-semibold text-orange-600">areakerja.com</span> ·
                <span>{{ $tip->created_at->translatedFormat('d F Y') }}</span>
            </div>

            <!-- Aksi -->
            <div class="flex items-center gap-4">
                <!-- Kembali -->
                <a href="{{ route('publik.tips.tipsKerja') }}"
                    class="flex items-center justify-center w-9 h-9 rounded-full bg-orange-500 text-white hover:bg-orange-600 transition">
                    <i class="fas fa-arrow-left"></i>
                </a>

                <!-- Share -->
                <div class="relative inline-block">
                    <button id="shareBtn"
                        class="flex items-center justify-center w-10 h-10 rounded-full border border-gray-400 text-gray-600 hover:text-orange-500 hover:border-orange-500 transition">
                        <i class="fas fa-share-alt text-lg"></i>
                    </button>

                    <div id="shareMenu" class="hidden absolute mt-2 right-0 bg-white shadow-lg rounded-xl p-3 w-48 z-50">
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
                        e.stopPropagation();
                        shareMenu.classList.toggle("hidden");
                    });

                    document.addEventListener("click", (e) => {
                        if (!shareMenu.contains(e.target) && !shareBtn.contains(e.target)) {
                            shareMenu.classList.add("hidden");
                        }
                    });
                </script>
            </div>
        </div>

        <!-- Isi Artikel -->
        <div class="prose max-w-none text-gray-800 leading-relaxed">
            {!! $tip->content !!}
        </div>
    </div>

    <!-- Rekomendasi Artikel -->
    <div class="w-full px-6 md:px-20 lg:px-40 py-10 bg-gray-50">
        <h2 class="text-2xl font-semibold mb-6 text-gray-800">Rekomendasi Lainnya</h2>

        <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 gap-6">
            @foreach ($rekomendasi as $item)
                <a href="{{ route('publik.tips.show', $item->id) }}"
                    class="block bg-white shadow-md rounded-lg overflow-hidden hover:shadow-xl transition">
                    <img src="{{ $item->image ? asset('storage/' . $item->image) : asset('img/dafdat.jpg') }}"
                        alt="{{ $item->title }}" class="w-full h-40 object-cover">
                    <div class="p-4">
                        <h3 class="font-semibold text-lg mb-2 text-gray-800">
                            {{ $item->title }}
                        </h3>
                        <p class="text-sm text-gray-500">
                            {{ $item->created_at->translatedFormat('d F Y') }}
                        </p>
                    </div>
                </a>
            @endforeach
        </div>
    </div>
@endsection
