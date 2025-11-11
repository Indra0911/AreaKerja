@extends('superadmin.layouts.app')

@section('content')
    @include('superadmin.layouts.header', ['title' => 'Detail Perusahaan'])

    <div
        class="max-w-4xl mx-auto bg-white p-6 border rounded text-sm mt-6 
            shadow-[0_8px_10px_-3px_rgba(0,0,0,0.2)]">

        <!-- Header -->
        <div class="flex items-center justify-between border rounded-lg shadow-sm p-6 mb-6">
            <!-- Logo -->
            <div class="w-28 h-28 flex items-center justify-center overflow-hidden">
                <img src="{{ optional($perusahaan)->img_profile == 'blank.png'
                    ? asset('img/blank.png')
                    : (optional($perusahaan)->img_profile 
                        ? asset('storage/' . optional($perusahaan)->img_profile)
                        : asset('img/blank.png')) }}"
                    alt="Logo Perusahaan" class="object-contain w-full h-full">
            </div>

            <!-- Nama Perusahaan -->
            <div class="flex-1 text-center">
                <p class="font-semibold text-lg">{{ optional($perusahaan)->namaPerusahaan ?? '-' }}</p>
            </div>
        </div>

        <!-- Deskripsi -->
        <div class="mb-6">
            <h2 class="font-semibold text-gray-800 mb-1">Deskripsi</h2>
            <p class="text-gray-700 leading-relaxed">
                {{ optional($perusahaan)->deskripsi ?? '-' }}
            </p>
        </div>

        <!-- Visi -->
        <div class="mb-6">
            <h2 class="font-semibold text-gray-800 mb-1">Visi</h2>
            <ul class="list-disc ml-6 text-gray-700">
                <li>{{ optional($perusahaan)->visi ?? '-' }}</li>
            </ul>
        </div>

        <!-- Misi -->
        <div class="mb-6">
            <h2 class="font-semibold text-gray-800 mb-1">Misi</h2>
            <ul class="list-disc ml-6 text-gray-700 space-y-1">
                @if (optional($perusahaan)->misi)
                    @foreach (explode("\n", optional($perusahaan)->misi) as $misi)
                        <li>{{ $misi }}</li>
                    @endforeach
                @else
                    <li>-</li>
                @endif
            </ul>
        </div>

        <!-- Data Perusahaan -->
        <div class="mb-6">
            <h2 class="font-semibold text-gray-800 mb-2">Data Perusahaan</h2>
            <div class="space-y-1">
                <p>User ID : {{ optional($perusahaan)->id ?? '-' }}</p>
                <p>Username : {{ optional(optional($perusahaan)->user)->username ?? '-' }}</p>
                <p>Email : {{ optional(optional($perusahaan)->user)->email ?? '-' }}</p>
                <p>Kata Sandi : ********</p>
                <p>Nama Perusahaan : {{ optional($perusahaan)->namaPerusahaan ?? '-' }}</p>
                <p>Legalitas : {{ optional($perusahaan)->legalitas ?? '-' }}</p>
            </div>
        </div>

        <!-- Kontak -->
        <div class="mb-6">
            <h2 class="font-semibold text-gray-800 mb-2">Kontak</h2>
            <div class="space-y-1">
                <p>Telepon Perusahaan : {{ optional($perusahaan)->teleponPerusahaan ?? '-' }}</p>
                <p>Whatsapp : {{ optional($perusahaan)->whatsapp ?? '-' }}</p>
            </div>
        </div>

        <!-- Lowongan -->
<div class="mb-10">
    <h2 class="font-semibold text-gray-800 mb-2">Lowongan</h2>
    @php
        $lowongans = optional($perusahaan)->lowongans;
    @endphp

    @if ($lowongans && $lowongans->count() > 0)
        <div class="space-y-4">
            @foreach ($lowongans as $lowongan)
                <div class="p-4 bg-white shadow rounded-md border">
                    <a href="{{ route('sa.dtcompeny.lowongan.show', $lowongan->id) }}"
                        class="text-lg text-blue-600 font-medium hover:underline">
                        {{ $lowongan->nama ?? '-' }}
                    </a>
                    <div class="text-sm text-gray-600 mt-1">
                        📍 {{ $lowongan->alamat ?? '-' }} <br>
                        ⏱️ Diposting {{ $lowongan->created_at?->diffForHumans() ?? '-' }}
                    </div>
                </div>
            @endforeach
        </div>
    @else
        <p class="text-gray-500">Belum ada lowongan</p>
    @endif
</div>


        <!-- Tombol Aksi -->
        @if($perusahaan)
            <div class="flex flex-col items-center space-y-3">
                <a href="{{ route('sa.dtcompeny.lowongan.create', ['perusahaan_id' => optional($perusahaan)->id]) }}"
                    class="bg-orange-500 hover:bg-orange-600 text-white px-6 py-2 rounded w-1/2 text-center">
                    Tambah Lowongan
                </a>
                <a href="{{ route('sa.dtcompeny.perusahaan.edit', optional($perusahaan)->id) }}"
                    class="bg-blue-500 hover:bg-blue-600 text-white px-6 py-2 rounded w-1/2 text-center">
                    Edit
                </a>

                <!-- Tombol hapus -->
                <button type="button" onclick="confirmDelete({{ optional($perusahaan)->id }})"
                    class="bg-red-500 hover:bg-red-600 text-white px-6 py-2 rounded w-1/2 text-center">
                    Hapus
                </button>

                <!-- Form hapus -->
                <form id="delete-form-{{ optional($perusahaan)->id }}"
                    action="{{ route('sa.dtcompeny.perusahaan.destroy', optional($perusahaan)->id) }}" method="POST"
                    style="display:none;">
                    @csrf
                    @method('DELETE')
                </form>
            </div>
        @endif

        {{-- Notifikasi & Modal tetap sama --}}
        {{-- (tidak diubah karena tidak terpengaruh null) --}}
    </div>
@endsection
