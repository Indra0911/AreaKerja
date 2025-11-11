@extends('perusahaan.layouts.app')

@section('title', 'Dashboard Perusahaan')

@section('content')
<div class="p-8">
    <div class="space-y-8">
        <!-- Header Dashboard -->
        <div>
            <h1 class="text-orange-500 text-sm font-semibold">Dashboard</h1>
            <h2 class="text-2xl font-bold text-gray-900">Selamat Datang Di Area Kerja</h2>
            <p class="text-lg text-gray-700">{{ $perusahaan->nama ?? 'Perusahaan' }}</p>
        </div>

        <!-- Container Utama -->
        <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
            <!-- Card Lowongan -->
            <div class="md:col-span-2 bg-orange-500 rounded-xl p-6 shadow-lg border border-gray-200">
                <h3 class="text-lg font-bold text-white mb-4">Lowongan Saya</h3>

                @if($lowongans->isEmpty())
                    <!-- Jika belum ada lowongan -->
                    <div class="flex justify-between items-center bg-white text-orange-500 px-4 py-3 rounded-lg mb-4">
                        <span class="font-medium">Belum ada lowongan terpasang</span>
                        <a href="{{ route('perusahaan.lowongan.index') }}"
                           class="border border-orange-500 text-orange-500 px-3 py-1 rounded-lg text-sm font-semibold hover:bg-orange-500 hover:text-white transition">
                            Tambah Lowongan
                        </a>
                    </div>
                @else
                    <!-- Tampilkan daftar lowongan -->
                    <div class="space-y-4">
                        @foreach ($lowongans as $lowongan)
                            <div class="flex justify-between items-center bg-white border border-gray-200 rounded-xl p-4 shadow-sm hover:shadow-md transition">
                                <!-- Kiri -->
                                <div class="flex items-center gap-4">
                                    <img src="{{ asset('img/logo_seveninc.webp') }}" alt="Logo" class="w-12 h-12 object-contain">
                                    <div>
                                        <p class="text-sm text-gray-500">{{ $perusahaan->nama ?? 'Perusahaan' }}</p>
                                        <h4 class="font-bold text-gray-900">{{ $lowongan->nama }}</h4>
                                        <p class="text-sm text-gray-600">{{ $lowongan->lokasi ?? 'Lokasi tidak tersedia' }}</p>

                                        @if($lowongan->gaji_awal && $lowongan->gaji_akhir)
                                            <div class="inline-block mt-1 bg-gray-200 text-gray-900 text-xs font-semibold px-3 py-1 rounded">
                                                Rp{{ number_format($lowongan->gaji_awal, 0, ',', '.') }} - Rp{{ number_format($lowongan->gaji_akhir, 0, ',', '.') }} per bulan
                                            </div>
                                        @else
                                            <div class="inline-block mt-1 bg-gray-200 text-gray-600 text-xs font-semibold px-3 py-1 rounded">
                                                Gaji tidak dicantumkan
                                            </div>
                                        @endif
                                    </div>
                                </div>

                                <!-- Kanan -->
                                <div class="flex items-center gap-3">
                                    <!-- Tingkatan -->
                                    <span class="border-2 border-gray-600 text-gray-500 bg-gray-70 text-sm px-5 py-2 rounded-md">
                                        {{ ucfirst($lowongan->tingkatan ?? 'Silver') }}
                                    </span>

                                    <!-- Tombol Lihat Pelamar -->
                                    <a href="{{ route('perusahaan.Pelamar.index', $lowongan->id) }}"
                                       class="bg-orange-500 text-white text-sm font-semibold px-5 py-2 rounded-md hover:bg-orange-600 transition">
                                        Lihat Pelamar
                                    </a>
                                </div>
                            </div>
                        @endforeach
                    </div>

                    <div class="mt-4 text-left">
                        <a href="{{ route('perusahaan.lowongan.index') }}"
                           class="text-sm font-medium text-white hover:underline">
                            Lihat Semua
                        </a>
                    </div>
                @endif

                <!-- Kartu Top Up Koin -->
                <div class="bg-white rounded-2xl shadow-md px-3 py-3 flex items-center justify-between w-40 mt-6 border border-gray-200">
                    <div>
                        <p class="text-orange-500 text-2xl font-bold">0</p>
                        <div class="flex items-center space-x-1">
                            <p class="text-green-500 text-sm font-medium">Top Up Koin</p>
                            <span class="text-green-500 font-bold text-lg">+</span>
                        </div>
                    </div>
                    <img src="https://img.icons8.com/color/48/000000/coins.png" alt="Coins" class="w-10 h-10">
                </div>
            </div>

            <!-- Card Kandidat (tidak diubah) -->
            <div class="bg-orange-500 text-white rounded-xl p-4 shadow-md flex flex-col items-center space-y-3">
                <h3 class="text-xl font-bold">Kandidat Saya</h3>

                <button class="bg-white text-orange-500 w-full py-3 rounded-md text-sm font-semibold hover:bg-gray-100 transition">
                    Lihat Kandidat
                </button>
                <button class="bg-white text-orange-500 w-full py-3 rounded-md text-sm font-semibold hover:bg-gray-100 transition">
                    Cari Kandidat
                </button>
            </div>
        </div>
    </div>

    <!-- Tentang Area Kerja -->
    <section class="mt-8">
        <h2 class="text-center text-2xl font-bold text-orange-500 mb-10">Tentang Area Kerja</h2>
        <div class="flex flex-col md:flex-row items-start gap-8">
            <div class="flex-1 flex justify-center">
                <img src="{{ asset('icon/tendang.png') }}" alt="Ilustrasi" class="h-54">
            </div>
            <div class="flex-1 mt-12 flex justify-center">
                <div class="max-w-sm bg-orange-500 p-6 rounded-xl shadow border border-orange-200">
                    <div class="flex items-center gap-4 mb-4">
                        <img src="{{ asset('img/logo_aker_putih.png') }}" class="w-10 h-10" alt="areakerja.com">
                        <div class="text-white">
                            <div class="font-bold text-xl">01</div>
                            <h3 class="font-bold">Mencari Lowongan</h3>
                        </div>
                    </div>
                    <p class="text-sm font-semibold text-white leading-relaxed">
                        Area Kerja menyediakan platform bagi para pencari kerja
                        untuk mendapatkan posisi kerja yang sesuai dengan keahlian mereka.
                    </p>
                </div>
            </div>

            <div class="flex-1 flex flex-col gap-6">
                <div class="flex flex-col max-w-sm text-orange-500 gap-3 bg-white p-4 rounded-xl shadow border border-orange-500">
                    <div class="flex items-start gap-4">
                        <img src="{{ asset('img/logo_aker.png') }}" class="w-10 h-10" alt="areakerja.com">
                        <div class="text-orange-500">
                            <div class="font-bold text-xl">02</div>
                            <h3 class="font-bold">Lowongan Terbaru</h3>
                        </div>
                    </div>
                    <p class="text-sm font-semibold text-orange-500 leading-relaxed">
                        Area Kerja selalu menyediakan lowongan terbaru dari berbagai bidang keahlian.
                    </p>
                </div>

                <div class="flex flex-col text-orange-500 items-start gap-3 max-w-sm bg-white p-4 rounded-xl shadow border border-orange-500">
                    <div class="flex items-start gap-4">
                        <img src="{{ asset('img/logo_aker.png') }}" class="w-10 h-10" alt="areakerja.com">
                        <div class="text-orange-500">
                            <div class="font-bold text-xl">03</div>
                            <h3 class="font-bold">Pasti Cocok</h3>
                        </div>
                    </div>
                    <p class="text-sm font-semibold leading-relaxed">
                        Pelamar yang terdaftar merupakan orang yang siap kerja secara mental dan keahlian.
                    </p>
                </div>
            </div>
        </div>
    </section>
</div>
@endsection
