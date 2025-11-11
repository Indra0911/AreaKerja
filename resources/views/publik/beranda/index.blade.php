@extends('publik.layouts.app')

@section('content')
    <div class="max-w-6xl mx-auto px-4 py-6">
        <!-- Search Bar -->
        <div class="flex flex-col md:flex-row items-center gap-3">
            <div class="relative flex-1">
                <span class="absolute inset-y-0 left-0 pl-3 flex items-center text-gray-400">🔍</span>
                <input type="text" placeholder="Posisi lowongan, kata kunci, perusahaan..."
                    class="w-full pl-10 border rounded-md px-4 py-2 focus:ring-2 focus:ring-orange-400">
            </div>
            <div class="relative flex-1">
                <span class="absolute inset-y-0 left-0 pl-3 flex items-center text-gray-400">📍</span>
                <input type="text" placeholder="Kota, provinsi, kode pos, atau lokasi..."
                    class="w-full pl-10 border rounded-md px-4 py-2 focus:ring-2 focus:ring-orange-400">
            </div>
            <button class="bg-orange-500 hover:bg-orange-600 text-white px-6 py-2 rounded-md">
                Cari Lowongan Kerja
            </button>
        </div>

        <!-- Info Text -->
        <div class="text-center mt-4">
            <span class="text-sm text-gray-600">
                <span class="text-orange-500 font-medium">Lamar Pekerjaan Kamu</span> – Dengan waktu dan langkah yang cepat
            </span>
        </div>

        <!-- Kategori Pekerjaan Populer -->
        <div class="mt-6">
            <h2 class="text-sm font-semibold text-gray-700 mb-3">KATEGORI PEKERJAAN POPULER</h2>
            <div class="grid grid-cols-2 sm:grid-cols-3 md:grid-cols-5 gap-3">
                <div class="border rounded-md py-2 text-center text-sm cursor-pointer hover:bg-orange-50">Teknologi</div>
                <div class="border rounded-md py-2 text-center text-sm cursor-pointer hover:bg-orange-50">Pelayanan</div>
                <div class="border rounded-md py-2 text-center text-sm cursor-pointer hover:bg-orange-50">Administrasi</div>
                <div class="border rounded-md py-2 text-center text-sm cursor-pointer hover:bg-orange-50">Pemasaran</div>
                <div class="border rounded-md py-2 text-center text-sm text-red-600 bg-red-50 border-red-200">🔥 Full Time
                </div>

                <div class="border rounded-md py-2 text-center text-sm cursor-pointer hover:bg-orange-50">Pendidik</div>
                <div class="border rounded-md py-2 text-center text-sm cursor-pointer hover:bg-orange-50">Customer Service
                </div>
                <div class="border rounded-md py-2 text-center text-sm cursor-pointer hover:bg-orange-50">Keuangan</div>
                <div class="border rounded-md py-2 text-center text-sm cursor-pointer hover:bg-orange-50">Kasir</div>
                <div class="border rounded-md py-2 text-center text-sm text-blue-600 bg-blue-50 border-blue-200">🌐 WFO/WFH
                </div>

                <div class="border rounded-md py-2 text-center text-sm cursor-pointer hover:bg-orange-50">Admin</div>
                <div class="border rounded-md py-2 text-center text-sm cursor-pointer hover:bg-orange-50">Programmer</div>
                <div class="border rounded-md py-2 text-center text-sm cursor-pointer hover:bg-orange-50">Marketing</div>
                <div class="border rounded-md py-2 text-center text-sm cursor-pointer hover:bg-orange-50">Multimedia</div>
                <div class="border rounded-md py-2 text-center text-sm text-orange-600 bg-orange-50 border-orange-200">🎓
                    Graduate</div>
            </div>
        </div>

        <!-- Tab Menu -->
        <div class="mt-6 border-b flex justify-center space-x-6 text-sm font-medium">
            <button class="pb-2 border-b-2 border-orange-500 text-orange-600">UMPAN LOWONGAN</button>
            <button class="pb-2 text-gray-500 hover:text-orange-500">PENCARIAN BARU-BARU INI</button>
        </div>
    </div>

    <div class="max-w-6xl mx-auto px-4 py-6">
        <!-- Job List -->
        <div class="grid md:grid-cols-2 gap-6 mt-6" id="job-list">
            @include('publik.beranda.job-list-card')
        </div>
    </div>

    <!-- Load More -->
    <div class="flex justify-center mt-6 mb-8">
        <button id="loadMore" class="bg-orange-500 hover:bg-orange-600 text-white px-6 py-2 rounded-md">
            Muat Lebih Banyak
        </button>
    </div>

    <script>
        document.addEventListener("DOMContentLoaded", function() {
            let currentItem = 2; // jumlah card awal yang tampil
            const items = document.querySelectorAll(".job-card");
            const loadMoreBtn = document.getElementById("loadMore");

            // tampilkan awal
            for (let i = 0; i < currentItem; i++) {
                items[i].classList.remove("hidden");
            }

            loadMoreBtn.onclick = () => {
                for (let i = currentItem; i < currentItem + 2; i++) {
                    if (items[i]) items[i].classList.remove("hidden");
                }
                currentItem += 2;

                if (currentItem >= items.length) {
                    loadMoreBtn.style.display = "none";
                }
            };
        });
    </script>
@endsection
