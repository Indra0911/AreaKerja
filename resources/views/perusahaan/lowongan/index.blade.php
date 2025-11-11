@extends('perusahaan.layouts.app')

@section('content')
<div class="max-w-6xl mx-auto mt-10 mb-10 bg-white border border-gray-200 rounded-2xl shadow-sm p-10 relative">

    {{-- Header Perusahaan --}}
    <div class="flex items-center space-x-4 mb-8 border-b border-gray-300 pb-4">
        <img src="{{ asset('img/logo_seveninc.webp') }}" alt="Logo" class="w-14 h-14 object-contain">
        <div>
            <h2 class="text-lg font-bold text-gray-900">{{ $perusahaan->nama ?? 'Seven_Inc' }}</h2>
            <p class="text-sm text-gray-600">{{ $perusahaan->bidang ?? 'Jasa TI dan Konsultan TI' }}</p>
            <p class="text-xs text-gray-500">
                {{ $perusahaan->kota ?? 'Jakarta Timur' }}{{ $perusahaan->provinsi ? ', '.$perusahaan->provinsi : '' }}
            </p>
        </div>
    </div>

    {{-- Judul & Filter --}}
    <div class="flex justify-between items-center mb-6">
        <h2 class="text-lg font-semibold text-gray-800">Lowongan</h2>

        {{-- Filter Dropdown --}}
        <form method="GET" action="{{ route('perusahaan.lowongan.index') }}" class="flex space-x-3">
            <select name="jenis" 
                class="border border-gray-300 rounded-lg px-4 py-2 text-gray-700 focus:ring-orange-500 focus:border-orange-500"
                onchange="this.form.submit()">
                <option value="">Semua Jenis Pekerjaan</option>
                @foreach($lowongans->pluck('jenis')->unique() as $jenis)
                    @if($jenis)
                        <option value="{{ $jenis }}" {{ request('jenis') == $jenis ? 'selected' : '' }}>
                            {{ $jenis }}
                        </option>
                    @endif
                @endforeach
            </select>

            <select name="kategori" 
                class="border border-gray-300 rounded-lg px-4 py-2 text-gray-700 focus:ring-orange-500 focus:border-orange-500"
                onchange="this.form.submit()">
                <option value="">Semua Kategori</option>
                @foreach($lowongans->pluck('kategori')->unique() as $kategori)
                    @if($kategori)
                        <option value="{{ $kategori }}" {{ request('kategori') == $kategori ? 'selected' : '' }}>
                            {{ $kategori }}
                        </option>
                    @endif
                @endforeach
            </select>
        </form>
    </div>

    {{-- Konten Lowongan --}}
    @php
        $filteredLowongans = $lowongans->filter(function($item) {
            return (!request('jenis') || $item->jenis == request('jenis')) &&
                   (!request('kategori') || $item->kategori == request('kategori'));
        });
    @endphp

    @if($filteredLowongans->isEmpty())
        <div class="border border-gray-400 rounded-xl py-24 flex flex-col items-center justify-center text-gray-500">
            <i class="w-12 h-12 mb-3 opacity-70" data-feather="file-text"></i>
            <p class="text-gray-500 text-base">Tidak ada lowongan yang sesuai</p>
        </div>
    @else
        <div id="lowongan-container" class="grid grid-cols-1 md:grid-cols-2 gap-8 mt-6">
            @foreach ($filteredLowongans as $index => $lowongan)
                <a href="{{ route('perusahaan.lowongan.detail', $lowongan->id) }}" 
                   class="lowongan-item block border border-gray-500 rounded-2xl p-6 shadow hover:shadow-lg hover:-translate-y-1 hover:border-orange-400 transition-all duration-300 bg-white {{ $index >= 4 ? 'hidden' : '' }}">
                    <div class="flex flex-col h-full justify-between">
                        <div>
                            <h3 class="text-xl font-semibold text-gray-800 mb-2">{{ $lowongan->nama }}</h3>
                            <p class="text-sm text-gray-600 mb-1">{{ $lowongan->jenis }} • {{ $lowongan->kategori }}</p>
                            <p class="text-xs text-gray-500 mb-2">
                                {{ trim(($perusahaan->alamat ?? '') . 
                                ($perusahaan->kota ? ' - '.$perusahaan->kota : '') . 
                                ($perusahaan->provinsi ? ' - '.$perusahaan->provinsi : ''), ' -') }}
                            </p>
                            <p class="text-sm text-gray-800 font-semibold mb-3">
                                @if($lowongan->gaji_awal && $lowongan->gaji_akhir)
                                    Rp{{ number_format($lowongan->gaji_awal, 0, ',', '.') }} - 
                                    Rp{{ number_format($lowongan->gaji_akhir, 0, ',', '.') }}
                                    <span class="font-normal text-gray-600">/ bulan</span>
                                @elseif($lowongan->gaji_awal)
                                    Mulai dari Rp{{ number_format($lowongan->gaji_awal, 0, ',', '.') }}
                                    <span class="font-normal text-gray-600">/ bulan</span>
                                @else
                                    <span class="text-gray-500 italic">Gaji tidak dicantumkan</span>
                                @endif
                            </p>
                            <p class="text-sm text-gray-500 mb-4">
                                {{ Str::limit($lowongan->deskripsi, 100) }}
                            </p>
                        </div>
                        <div class="flex justify-between items-center pt-3 border-t border-gray-200">
                            <span class="text-sm text-gray-500">
                                {{ $lowongan->batas_lamaran ? $lowongan->batas_lamaran->format('d M Y') : '-' }}
                            </span>
                            <span class="text-orange-500 text-sm font-medium hover:underline">Lihat Detail</span>
                        </div>
                    </div>
                </a>
            @endforeach
        </div>

        {{-- Tombol Memuat --}}
        @if($filteredLowongans->count() > 4)
            <div class="flex justify-center mt-8">
                <button id="loadMoreBtn" 
                        class="bg-orange-500 text-white font-semibold px-8 py-3 rounded-md shadow hover:bg-orange-600 transition-all duration-200">
                    Memuat
                </button>
            </div>
        @endif
    @endif

    {{-- Tombol Tambah --}}
    <div class="flex justify-end mt-10">
        <a href="{{ route('perusahaan.lowongan.create') }}"
           class="bg-orange-500 text-white font-semibold px-6 py-3 rounded-lg shadow-md hover:bg-orange-600 transition-all duration-200">
            Tambah Lowongan
        </a>
    </div>
</div>

<script>
    feather.replace();

    document.addEventListener('DOMContentLoaded', function() {
        const items = document.querySelectorAll('.lowongan-item');
        const loadMoreBtn = document.getElementById('loadMoreBtn');
        let expanded = false;
        const perPage = 4;

        if (loadMoreBtn) {
            loadMoreBtn.addEventListener('click', function() {
                if (!expanded) {
                    // Tampilkan semua
                    items.forEach(item => item.classList.remove('hidden'));
                    loadMoreBtn.textContent = 'Tampilkan lebih sedikit';
                    expanded = true;
                } else {
                    // Kembalikan ke 4 pertama
                    items.forEach((item, index) => {
                        if (index >= perPage) item.classList.add('hidden');
                    });
                    loadMoreBtn.textContent = 'Memuat';
                    expanded = false;
                }
            });
        }
    });
</script>
@endsection
