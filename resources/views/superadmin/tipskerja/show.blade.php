@extends('superadmin.layouts.app')
@section('content')
    <!-- Header -->
    @include('superadmin.layouts.header', ['title' => 'Detail Tips Kerja'])

    <div class="mt-6">
        <!-- Foto Sampul -->
        <div class="mt-5 flex justify-center">
            @if ($tips->image)
                <img src="{{ asset('storage/' . $tips->image) }}" class="w-full h-80 object-cover rounded-lg"
                    alt="{{ $tips->title }}">
            @endif
        </div>

        <!-- Judul -->
        <h1 class="flex justify-center mt-8 mb-6 text-3xl font-bold">{{ $tips->title }}</h1>

        <!-- Meta -->
        <div class="flex items-center justify-between text-sm text-gray-500 mb-6">
            <div>
                <span class="font-semibold text-orange-600">areakerja.com</span> ·
                <span>{{ date('d M Y') }}</span>
            </div>

            <!-- Icon Baca Selengkapnya + Share -->
            <div class="flex items-center gap-4">
                <!-- Baca Selengkapnya -->
                <a href="{{ route('admin.tipskerja.index') }}"
                    class="flex items-center justify-center w-9 h-9 rounded-full bg-orange-500 text-white hover:bg-ore-600 transition">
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
        <div class="mt-4 ml-20">
            <span>{!! $tips->content !!}</span>
        </div>

        <div class="flex flex-col items-center gap-4 mt-8">
            <a href="{{ route('sa.tipskerja.edit', $tips->id) }}"
                class="inline-block text-center px-10 p-2 text-white bg-blue-500 rounded-md">
                Edit
            </a>
            <form action="{{ route('sa.tipskerja.destroy', $tips->id) }}" method="POST">
                @csrf
                @method('DELETE')
                <button class="bg-red-500 rounded-md px-8 py-2 text-white">Hapus</button>
            </form>
        </div>
    </div>
@endsection
