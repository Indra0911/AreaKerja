@extends('perusahaan.layouts.app')

@section('content')
<div class="max-w-4xl mx-auto p-6 bg-white rounded-lg shadow z-20 mb-10 mt-10 space-y-6">

    {{-- Header Perusahaan --}}
    <div class="flex items-center space-x-4 mb-6">
        <img src="{{ asset('img/logo_seveninc.webp') }}" alt="Logo Perusahaan" class="w-16 h-16 object-contain">
        <div>
            <h1 class="text-xl font-semibold">{{ $perusahaan->namaPerusahaan ?? 'Nama Perusahaan' }}</h1>
            <p class="text-gray-600 text-sm">{{ $perusahaan->jenisPerusahaan ?? 'Jenis Usaha' }}</p>
        </div>
    </div>

    {{-- Judul --}}
    <h2 class="text-lg font-semibold border-b-2 border-orange-500 pb-2 mb-4">Daftar Alamat</h2>

    @php
        $jumlahAlamat = $alamats->count();
    @endphp

    @foreach($alamats as $alamat)
    <div class="border border-orange-400 p-4 rounded-lg mb-4">
        {{-- Label --}}
        <h3 class="font-semibold text-orange-600 mb-1">{{ $alamat->label ?? 'Alamat' }}</h3>

        {{-- Detail Alamat --}}
        <p class="text-gray-700 text-sm mb-2">
            {{ $alamat->detail }},
            {{ $alamat->kecamatan }},
            {{ $alamat->kota }},
            {{ $alamat->provinsi }}
        </p>

        {{-- Tombol Aksi --}}
        <div class="flex flex-wrap gap-2">
            {{-- Tombol Edit --}}
            <a href="{{ route('perusahaan.profil.alamat.edit1', $alamat->id) }}"
                class="text-sm bg-blue-500 text-white px-3 py-1 rounded hover:bg-blue-600 transition">
                Edit
            </a>

            {{-- Tombol Ganti Alamat Utama --}}
            @if(!$alamat->utama && $jumlahAlamat > 1)
            <form action="{{ route('perusahaan.profil.alamat.update', $alamat->id) }}" method="POST">
                @csrf
                <input type="hidden" name="utama" value="1">
                <button type="submit"
                    class="text-sm bg-green-500 text-white px-3 py-1 rounded hover:bg-green-600 transition">
                    Ganti Alamat Utama
                </button>
            </form>
            @endif

            {{-- Tombol Hapus (Popup) --}}
            <button type="button" onclick="openDeleteModal({{ $alamat->id }})"
                class="text-sm bg-red-500 text-white px-3 py-1 rounded hover:bg-red-600 transition">
                Hapus
            </button>

            {{-- Form hapus tersembunyi --}}
            <form id="delete-form-{{ $alamat->id }}"
                action="{{ route('perusahaan.profil.alamat.destroy', $alamat->id) }}" method="POST" class="hidden">
                @csrf
                @method('DELETE')
            </form>
        </div>

        {{-- Penanda alamat utama --}}
        @if($alamat->utama)
        <span class="text-xs text-green-600 mt-2 inline-block">(Alamat Utama)</span>
        @elseif($jumlahAlamat < 2)
        <span class="text-xs text-green-600 mt-2 inline-block">(Otomatis Alamat Utama)</span>
        @endif
    </div>
    @endforeach

    {{-- Tombol Aksi Halaman --}}
    <div class="mt-4 flex justify-end space-x-2">
        <a href="{{ route('perusahaan.profil.edit') }}"
            class="bg-gray-300 text-gray-800 px-4 py-2 rounded hover:bg-gray-400 transition">
            Batal
        </a>

        <a href="{{ route('perusahaan.profil.alamat.create') }}"
            class="bg-orange-500 text-white px-4 py-2 rounded hover:bg-orange-600 transition">
            Tambah Alamat
        </a>
    </div>

</div>

{{-- Modal Konfirmasi Hapus --}}
<div id="deleteModal"
    class="fixed inset-0 bg-black bg-opacity-50 hidden justify-center items-center z-50 transition-opacity duration-300">
    <div class="bg-white rounded-lg p-6 w-80 shadow-lg text-center transform transition-all duration-300 scale-95">
        <h3 class="text-lg font-semibold text-gray-800 mb-4">Hapus Alamat?</h3>
        <p class="text-sm text-gray-600 mb-6">
            Apakah Anda yakin ingin menghapus alamat ini? Tindakan ini tidak dapat dibatalkan.
        </p>
        <div class="flex justify-center space-x-4">
            <button id="confirmDelete"
                class="px-4 py-2 bg-orange-500 text-white rounded-md hover:bg-orange-600 transition">
                Ya, Hapus
            </button>
            <button id="cancelDelete"
                class="px-4 py-2 bg-gray-300 text-gray-700 rounded-md hover:bg-gray-400 transition">
                Batal
            </button>
        </div>
    </div>
</div>

{{-- Script Popup --}}
<script>
    let deleteId = null;

    function openDeleteModal(id) {
        deleteId = id;
        const modal = document.getElementById('deleteModal');
        modal.classList.remove('hidden');
        modal.classList.add('flex');
    }

    document.getElementById('cancelDelete').addEventListener('click', () => {
        const modal = document.getElementById('deleteModal');
        modal.classList.add('hidden');
        modal.classList.remove('flex');
    });

    document.getElementById('confirmDelete').addEventListener('click', () => {
        if (deleteId) {
            document.getElementById(`delete-form-${deleteId}`).submit();
        }
    });
</script>
@endsection
