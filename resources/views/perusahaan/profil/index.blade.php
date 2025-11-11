@extends('perusahaan.layouts.app')

@section('content')
<div class="max-w-6xl mx-auto px-8 py-8 bg-white min-h-screen mt-6 mb-10">

    {{-- Header Profil --}}
    <div class="flex items-center space-x-6 mb-8">
        <img src="{{ $perusahaan->img_profile ? asset('storage/'.$perusahaan->img_profile) : asset('img/blank.png') }}" 
             alt="Logo" class="w-24 h-24 object-contain border rounded-md p-1 bg-gray-50">

        <div>
            <h2 class="font-semibold text-xl">{{ $perusahaan->namaPerusahaan ?? 'Nama Perusahaan' }}</h2>
            <p class="text-gray-600 text-sm">{{ $perusahaan->jenisPerusahaan ?? '-' }} - {{ $perusahaan->legalitas ?? '-' }}</p>

            @if($perusahaan->alamatUtama)
                <p class="text-gray-400 text-xs">{{ $perusahaan->alamatUtama->fullAlamat() }}</p>
            @elseif($alamats->count())
                <p class="text-gray-400 text-xs">{{ $alamats->first()->fullAlamat() }}</p>
            @else
                <p class="text-gray-400 text-xs">Alamat Kosong</p>
            @endif

            <a href="{{ route('perusahaan.profil.edit') }}" class="text-xs border border-orange-500 text-orange-600 px-3 py-1 rounded mt-2 inline-block hover:bg-orange-500 hover:text-white transition">
                Edit Profil
            </a>
        </div>
    </div>

    {{-- Detail Profil --}}
    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
        <div class="md:col-span-2 space-y-4">
            <div>
                <label class="text-sm font-medium">Deskripsi</label>
                <textarea class="w-full border border-orange-400 rounded-md p-3 bg-gray-50" rows="4" disabled>{{ $perusahaan->deskripsi ?? 'Belum ada deskripsi perusahaan.' }}</textarea>
            </div>

            <div class="grid grid-cols-2 gap-4">
                <div>
                    <label class="text-sm font-medium">Badan Usaha</label>
                    <input type="text" class="w-full border border-orange-400 rounded-md p-2 bg-gray-50" value="{{ $perusahaan->jenisPerusahaan  ?? '-' }}" disabled>
                </div>
                <div>
                    <label class="text-sm font-medium">Visi</label>
                    <input type="text" class="w-full border border-orange-400 rounded-md p-2 bg-gray-50" value="{{ $perusahaan->visi ?? '-' }}" disabled>
                </div>
                <div class="md:col-span-2">
                    <label class="text-sm font-medium">Misi</label>
                    <textarea class="w-full border border-orange-400 rounded-md p-2 bg-gray-50" rows="2" disabled>{{ $perusahaan->misi ?? '-' }}</textarea>
                </div>
            </div>
        </div>

        <div class="border border-orange-400 rounded-md p-4">
            <h3 class="font-semibold mb-2">Kontak</h3>
            <ul class="text-sm space-y-1">
                <li><b>Website:</b> {{ $perusahaan->websitePerusahaan ?? '-' }}</li>
                <li><b>Telepon:</b> {{ $perusahaan->teleponPerusahaan ?? '-' }}</li>
                <li><b>Whatsapp:</b> {{ $perusahaan->whatsapp ?? '-' }}</li>
                <li><b>Email:</b> {{ $perusahaan->user->email ?? '-' }}</li>
            </ul>
        </div>
    </div>

    {{-- Tombol Lowongan --}}
    <div class="flex justify-center mt-10 flex-col items-center">
    <a href="{{ route('perusahaan.lowongan.index') }}" 
       class="border-2 border-orange-500 rounded-lg w-12 h-12 flex items-center justify-center 
              text-orange-600 text-2xl hover:bg-orange-500 hover:text-white 
              hover:shadow-lg hover:scale-110 transition transform duration-300">
        +
    </a>
<button class="mt-2 w-32 px-4 py-2 bg-orange-500 text-white font-medium rounded-lg 
               hover:bg-orange-600 hover:shadow-lg transition duration-300">
    Lowongan
</button>
</div>

</div>
@endsection
