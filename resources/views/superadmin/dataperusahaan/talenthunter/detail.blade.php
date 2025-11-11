@extends('superadmin.layouts.app')

@section('content')
    <!-- Header -->
    @include('superadmin.layouts.header', ['title' => 'Detail Talent Hunter'])

    <div class="w-full bg-white rounded-lg mt-6 shadow-md border p-6">
        <!-- Company Header with Logo -->
        <div class="flex items-center mb-6">
            <div class="w-16 h-16 bg-gray-200 rounded-lg flex items-center justify-center mr-4 overflow-hidden">
                <img src="{{ $talentHunter->perusahaan->img_profile == 'blank.png'
                    ? asset('img/blank.png')
                    : asset('storage/' . $talentHunter->perusahaan->img_profile) }}"
                    alt="Logo Perusahaan" class="object-contain w-full h-full">
            </div>
            <h2 class="text-2xl font-bold">{{ $talentHunter->perusahaan->namaPerusahaan }}</h2>
        </div>

        <!-- Deskripsi Section -->
        <div class="bg-gray-50 p-4 rounded-lg mb-6">
            <h3 class="font-medium text-lg mb-3">Deskripsi</h3>
            <p>{{ $talentHunter->perusahaan->deskripsi ?: 'Tidak ada deskripsi' }}</p>
        </div>

        <!-- Culture Perusahaan Section -->
        <div class="bg-gray-50 p-4 rounded-lg mb-6">
            <h3 class="font-medium text-lg mb-3">Culture Perusahaan</h3>
            <p>{{ $talentHunter->perusahaan->culture ?: 'Tidak ada culture perusahaan' }}</p>
        </div>

        <!-- Alamat Perusahaan Section -->
        <div class="bg-gray-50 p-4 rounded-lg mb-6">
            <h3 class="font-medium text-lg mb-3">Alamat Perusahaan</h3>
            @if($talentHunter->perusahaan->alamats->count() > 0)
                @foreach($talentHunter->perusahaan->alamats as $alamat)
                    <div class="mb-3 p-3 border rounded">
                        <p class="text-gray-700">
                            {{ $alamat->detail }}, {{ $alamat->desa }}, {{ $alamat->kecamatan }}, 
                            {{ $alamat->kota }}, {{ $alamat->provinsi }} {{ $alamat->kode_pos }}
                        </p>
                    </div>
                @endforeach
            @else
                <p>Tidak ada data alamat</p>
            @endif
        </div>

        <!-- Kriteria Kandidat Section -->
        <div class="bg-gray-50 p-4 rounded-lg mb-6">
            <h3 class="font-medium text-lg mb-3">Kriteria Kandidat</h3>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div>
                    <span class="font-medium">Posisi:</span>
                    <p>{{ $talentHunter->posisi }}</p>
                </div>
                <div>
                    <span class="font-medium">Gender:</span>
                    <p>{{ $talentHunter->gender == 'L' ? 'Laki-Laki' : 'Perempuan' }}</p>
                </div>
                <div>
                    <span class="font-medium">Rentang Gaji:</span>
                    <p>Rp {{ number_format($talentHunter->gaji_awal, 0, ',', '.') }} - Rp {{ number_format($talentHunter->gaji_akhir, 0, ',', '.') }}</p>
                </div>
                <div>
                    <span class="font-medium">Pengalaman Kerja:</span>
                    <p>{{ $talentHunter->pengalaman_kerja ?: 'Tidak ada persyaratan pengalaman' }}</p>
                </div>
            </div>
        </div>

        <!-- Action Buttons -->
        <div class="flex justify-end gap-3 mt-6">
            <a href="{{ route('sa.dtcompeny.talenthunter.edit', $talentHunter->id) }}" 
                class="bg-green-500 hover:bg-green-600 text-white px-4 py-2 rounded">
                Edit
            </a>
            <a href="{{ route('sa.dtcompeny.talenthunter.index') }}" 
                class="bg-red-500 hover:bg-red-600 text-white px-4 py-2 rounded">
                Kembali
            </a>
        </div>
    </div>
@endsection