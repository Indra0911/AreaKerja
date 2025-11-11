@extends('perusahaan.layouts.app')

@section('content')
<div class="max-w-6xl mx-auto px-6 py-8 bg-white min-h-screen mt-5 mb-5">

    <!-- ==================== HEADER PERUSAHAAN ==================== -->
    <div class="flex items-start space-x-5 mb-8">
        <img src="{{ asset('img/logo_seveninc.webp') }}" alt="Logo" class="w-16 h-16 object-contain">
        <div>
            <h2 class="text-2xl font-bold text-gray-900">{{ $lowongan->nama }}</h2>
            <p class="text-gray-700 text-sm font-medium">{{ $lowongan->perusahaan->nama ?? 'Perusahaan' }}</p>

            <!-- ✅ Lokasi/Alamat di Atas -->
            @php
                $alamatUtama = $lowongan->perusahaan->alamats->first() ?? null;
                $bagianAlamat = collect([
                    $alamatUtama->alamat ?? null,
                    $alamatUtama->kota ?? null,
                    $alamatUtama->provinsi ?? null
                ])->filter()->implode(', ');
            @endphp

            @if($bagianAlamat)
                <p class="text-gray-500 text-sm">{{ $bagianAlamat }}</p>
            @elseif($lowongan->lokasi)
                <p class="text-gray-500 text-sm">{{ $lowongan->lokasi }}</p>
            @else
                <p class="text-gray-500 text-sm">Lokasi tidak tersedia</p>
            @endif

            <!-- ✅ Gaji per bulan -->
            <p class="text-gray-800 font-semibold mt-2">
                @if($lowongan->gaji_awal && $lowongan->gaji_akhir)
                    Rp. {{ number_format($lowongan->gaji_awal, 0, ',', '.') }} –
                    Rp. {{ number_format($lowongan->gaji_akhir, 0, ',', '.') }}
                    <span class="font-normal text-gray-600">per bulan</span>
                @elseif($lowongan->gaji_awal)
                    Rp. {{ number_format($lowongan->gaji_awal, 0, ',', '.') }}
                    <span class="font-normal text-gray-600">per bulan</span>
                @elseif($lowongan->gaji_akhir)
                    Rp. {{ number_format($lowongan->gaji_akhir, 0, ',', '.') }}
                    <span class="font-normal text-gray-600">per bulan</span>
                @elseif($lowongan->label_gaji)
                    {{ $lowongan->label_gaji }}
                @else
                    <span class="text-gray-500 text-sm">Gaji tidak ditampilkan</span>
                @endif
            </p>

            <!-- Tombol Aksi -->
            <div class="flex space-x-3 mt-4">
                <button type="button"
                    onclick="openModal()"
                    class="flex items-center space-x-2 px-4 py-2 bg-red-50 text-red-600 border border-red-400 rounded-lg hover:bg-red-100 hover:shadow-lg transition-all duration-300">
                    <i data-feather="trash-2" class="w-4 h-4"></i>
                    <span class="text-sm font-medium">Tutup lowongan</span>
                </button>

                <a href="{{ route('perusahaan.lowongan.edit', $lowongan->id) }}"
                    class="flex items-center space-x-2 px-4 py-2 bg-orange-50 text-orange-500 border border-orange-400 rounded-lg hover:bg-orange-100 hover:shadow-lg transition-all duration-300">
                    <i data-feather="edit-3" class="w-4 h-4"></i>
                    <span class="text-sm font-medium">Edit lowongan</span>
                </a>
            </div>
        </div>
    </div>

    <hr class="my-6 border-gray-200">

    <!-- ==================== KONTEN UTAMA ==================== -->
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-10">

        <!-- ==================== KIRI ==================== -->
        <div class="lg:col-span-2 space-y-10">

            <!-- Detail Lowongan -->
            <div>
                <h3 class="text-lg font-semibold text-gray-800 mb-2">Detail Lowongan</h3>
                <div class="flex items-center space-x-4 mb-4">
                    <i data-feather="briefcase" class="w-5 h-5 text-gray-500"></i>
                    <div>
                        <p class="text-sm font-medium text-gray-700">Jenis Pekerjaan</p>
                        <span class="inline-block mt-1 px-3 py-1 bg-gray-100 text-gray-700 rounded-md text-xs font-medium">
                            {{ $lowongan->jenis }}
                        </span>
                    </div>
                </div>
            </div>

            <!-- ✅ Lokasi di Bawah -->
            <div>
                <h3 class="text-lg font-semibold text-gray-800 mb-1">Lokasi</h3>
                <div class="flex items-center space-x-4">
                    <i data-feather="map-pin" class="w-5 h-5 text-gray-500"></i>
                    <p class="text-gray-700 text-sm">
                        @if($bagianAlamat)
                            {{ $bagianAlamat }}
                        @elseif($lowongan->lokasi)
                            {{ $lowongan->lokasi }}
                        @else
                            Tidak ditentukan
                        @endif
                    </p>
                </div>
            </div>

            <!-- Deskripsi -->
            <div>
                <h3 class="text-lg font-semibold mb-2 text-gray-800">Deskripsi Lowongan</h3>
                <p class="text-sm text-gray-700 leading-relaxed">
                    {!! nl2br(e($lowongan->deskripsi)) !!}
                </p>
            </div>

            <!-- Tanggung Jawab -->
            @if($lowongan->tanggung_jawab)
            <div>
                <h3 class="text-lg font-semibold mb-2 text-gray-800">Tanggung Jawab</h3>
                <ul class="list-disc pl-5 space-y-1 text-gray-700 text-sm">
                    @foreach(explode("\n", $lowongan->tanggung_jawab) as $item)
                        <li>{{ $item }}</li>
                    @endforeach
                </ul>
            </div>
            @endif
        </div>

        <!-- ==================== KANAN ==================== -->
        <div>
            <div class="flex justify-between items-center mb-4">
                <h3 class="text-lg font-semibold">Lowongan Lainnya di {{ $lowongan->perusahaan->nama ?? 'Perusahaan' }}</h3>
                <a href="{{ route('perusahaan.lowongan.index') }}" class="text-orange-500 text-sm hover:underline">Lihat Semua</a>
            </div>

            <div class="space-y-4">
                @forelse ($lowonganLainnya as $lainnya)
                    @php
                        $alamatLain = collect([
                            $lainnya->perusahaan->alamats->first()->alamat ?? null,
                            $lainnya->perusahaan->alamats->first()->kota ?? null,
                            $lainnya->perusahaan->alamats->first()->provinsi ?? null
                        ])->filter()->implode(', ');
                    @endphp

                    <a href="{{ route('perusahaan.lowongan.detail', $lainnya->id) }}"
                       class="border rounded-lg p-4 flex items-center space-x-4 bg-white hover:shadow-xl hover:-translate-y-2 transition duration-300">
                        <img src="{{ asset('img/logo_seveninc.webp') }}" class="w-12 h-12 object-contain" alt="Logo">
                        <div>
                            <h4 class="font-semibold text-sm text-gray-800">{{ $lainnya->nama }}</h4>
                            <p class="text-xs text-gray-500">{{ $alamatLain ?: ($lainnya->lokasi ?? '-') }}</p>
                            <p class="text-xs text-gray-700 font-medium mt-1">
                                {{ $lainnya->gaji_awal ? 'Rp '.number_format($lainnya->gaji_awal, 0, ',', '.') : '' }}
                                -
                                {{ $lainnya->gaji_akhir ? 'Rp '.number_format($lainnya->gaji_akhir, 0, ',', '.') : '' }}
                                <span class="text-gray-500">/ bulan</span>
                            </p>
                        </div>
                    </a>
                @empty
                    <p class="text-sm text-gray-500">Belum ada lowongan lain.</p>
                @endforelse
            </div>
        </div>
    </div>
</div>

<!-- ==================== POPUP HAPUS LOWONGAN ==================== -->
<div id="modalHapus" class="hidden fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center z-50 transition-opacity duration-300">
    <div id="modalBox" class="bg-white w-full max-w-md rounded-2xl shadow-lg p-6 text-center transform scale-95 opacity-0 transition-all duration-300">
        <h3 class="text-lg font-semibold text-gray-800 mb-2">Konfirmasi Penghapusan</h3>
        <p class="text-sm text-gray-600 mb-6">
            Apakah Anda yakin ingin menutup lowongan <strong>{{ $lowongan->nama }}</strong>?<br>
            Tindakan ini tidak dapat dibatalkan.
        </p>

        <div class="flex justify-center space-x-4">
            <button onclick="closeModal()" class="px-4 py-2 bg-gray-200 text-gray-700 rounded-lg hover:bg-gray-300 transition">Batal</button>

            <form action="{{ route('perusahaan.lowongan.delete', $lowongan->id) }}" method="POST">
                @csrf
                @method('DELETE')
                <button type="submit"
                    class="px-4 py-2 bg-red-600 text-white rounded-lg hover:bg-red-700 transition">
                    Ya, Tutup Lowongan
                </button>
            </form>
        </div>
    </div>
</div>

<script>
    feather.replace();

    function openModal() {
        const overlay = document.getElementById('modalHapus');
        const modal = document.getElementById('modalBox');
        overlay.classList.remove('hidden');
        setTimeout(() => {
            overlay.classList.add('opacity-100');
            modal.classList.add('scale-100', 'opacity-100');
        }, 10);
    }

    function closeModal() {
        const overlay = document.getElementById('modalHapus');
        const modal = document.getElementById('modalBox');
        modal.classList.remove('scale-100', 'opacity-100');
        setTimeout(() => {
            overlay.classList.add('hidden');
        }, 300);
    }
</script>
@endsection
