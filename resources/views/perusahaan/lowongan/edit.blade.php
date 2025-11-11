@extends('perusahaan.layouts.app')

@section('content')
<div class="max-w-4xl mx-auto mt-10 mb-10 bg-white border border-gray-200 rounded-2xl shadow-sm p-10">
    
    {{-- Header Perusahaan --}}
    <div class="flex items-center space-x-4 mb-8 border-b border-gray-300 pb-4">
        <img src="{{ asset('img/logo_seveninc.webp') }}" alt="Logo" class="w-14 h-14 object-contain">
        <div>
            <h2 class="text-lg font-bold text-gray-900">{{ Auth::user()->perusahaan->nama ?? 'Nama Perusahaan' }}</h2>
            <p class="text-sm text-gray-600">{{ Auth::user()->perusahaan->bidang ?? 'Bidang Usaha' }}</p>
            <p class="text-xs text-gray-500">{{ Auth::user()->perusahaan->kota ?? '' }}, {{ Auth::user()->perusahaan->provinsi ?? '' }}</p>
        </div>
    </div>

    {{-- Judul Halaman --}}
    <h2 class="text-xl font-semibold text-gray-800 mb-8">Edit Lowongan</h2>

    <form action="{{ route('perusahaan.lowongan.update', $lowongan->id) }}" method="POST">
        @csrf
        @method('PUT')

        <!-- Judul dan Alamat -->
        <div class="grid grid-cols-2 gap-8 mb-6">
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Judul <span class="text-red-500">*</span></label>
                <input type="text" name="nama" value="{{ old('nama', $lowongan->nama) }}"
                    class="w-full border border-gray-300 rounded-lg p-3 text-gray-800 focus:ring-orange-500 focus:border-orange-500"
                    placeholder="Contoh: Staff IT Support" required>
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Alamat <span class="text-red-500">*</span></label>
                <input type="text" name="alamat"
                    class="w-full border border-gray-300 rounded-lg p-3 text-gray-800 focus:ring-orange-500 focus:border-orange-500"
                    value="{{ old('alamat', $lowongan->alamat ?? '') }}" placeholder="Pilih alamat perusahaan" required>
            </div>
        </div>

        <!-- Jenis Lowongan & Gaji -->
        <div class="grid grid-cols-4 gap-4 mb-6">
            <div class="col-span-1">
                <label class="block text-sm font-medium text-gray-700 mb-1">Jenis Lowongan</label>
                <select name="jenis"
                    class="w-full border border-gray-300 rounded-lg p-3 text-gray-800 focus:ring-orange-500 focus:border-orange-500">
                    <option value="Full Time" {{ old('jenis', $lowongan->jenis) == 'Full Time' ? 'selected' : '' }}>Full Time</option>
                    <option value="Part Time" {{ old('jenis', $lowongan->jenis) == 'Part Time' ? 'selected' : '' }}>Part Time</option>
                    <option value="Magang" {{ old('jenis', $lowongan->jenis) == 'Magang' ? 'selected' : '' }}>Magang</option>
                </select>
            </div>

            <div class="col-span-3">
                <label class="block text-sm font-medium text-gray-700 mb-1">Gaji</label>
                <div class="grid grid-cols-5 gap-2">
                    <input type="number" name="gaji_awal" value="{{ old('gaji_awal', $lowongan->gaji_awal) }}"
                        class="col-span-2 border border-gray-300 rounded-lg p-3 text-gray-800 focus:ring-orange-500 focus:border-orange-500"
                        placeholder="Rp Awal">
                    <input type="number" name="gaji_akhir" value="{{ old('gaji_akhir', $lowongan->gaji_akhir) }}"
                        class="col-span-2 border border-gray-300 rounded-lg p-3 text-gray-800 focus:ring-orange-500 focus:border-orange-500"
                        placeholder="Rp Akhir">
                    <select name="label_gaji"
                        class="col-span-1 border border-gray-300 rounded-lg p-3 text-gray-800 focus:ring-orange-500 focus:border-orange-500">
                        <option value="Bulan" {{ old('label_gaji', $lowongan->label_gaji ?? '') == 'Bulan' ? 'selected' : '' }}>Bulan</option>
                        <option value="Minggu" {{ old('label_gaji', $lowongan->label_gaji ?? '') == 'Minggu' ? 'selected' : '' }}>Minggu</option>
                        <option value="Hari" {{ old('label_gaji', $lowongan->label_gaji ?? '') == 'Hari' ? 'selected' : '' }}>Hari</option>
                    </select>
                </div>
            </div>
        </div>

        <!-- Deskripsi -->
        <div class="mb-8">
            <label class="block text-sm font-medium text-gray-700 mb-1">Deskripsi</label>
            <textarea name="deskripsi" rows="5"
                class="w-full border border-gray-300 rounded-lg p-3 text-gray-800 focus:ring-orange-500 focus:border-orange-500"
                placeholder="Deskripsi pekerjaan secara detail...">{{ old('deskripsi', $lowongan->deskripsi) }}</textarea>
        </div>

        <!-- Syarat Pekerjaan -->
        <div class="border-t border-gray-300 pt-6 mb-6">
            <h3 class="font-semibold text-gray-800 mb-4 text-lg">Syarat Pekerjaan</h3>

            <!-- Pendidikan -->
            <div class="mb-5">
                <label class="block text-sm font-medium text-gray-700 mb-2">Pendidikan</label>
                <div class="flex flex-wrap gap-4 text-sm text-gray-700">
                    @foreach(['SD','SMP','SMA','SMK','D3','S1','S2','S3'] as $pend)
                        <label class="flex items-center space-x-2">
                            <input type="radio" name="pendidikan" value="{{ $pend }}"
                                {{ old('pendidikan', $lowongan->pendidikan ?? '') == $pend ? 'checked' : '' }}
                                class="text-orange-500 focus:ring-orange-500">
                            <span>{{ $pend }}</span>
                        </label>
                    @endforeach
                </div>
            </div>

            <!-- Jurusan -->
            <div class="mb-5">
                <label class="block text-sm font-medium text-gray-700 mb-1">Jurusan</label>
                <input type="text" name="jurusan" value="{{ old('jurusan', $lowongan->jurusan ?? '') }}"
                    class="w-full border border-gray-300 rounded-lg p-3 text-gray-800 focus:ring-orange-500 focus:border-orange-500"
                    placeholder="Jurusan yang dibutuhkan">
            </div>

            <!-- Gender -->
            <div class="mb-5">
                <label class="block text-sm font-medium text-gray-700 mb-1">Gender</label>
                <div class="flex items-center gap-6 text-sm text-gray-700">
                    <label class="flex items-center space-x-2">
                        <input type="radio" name="gender" value="Laki-Laki"
                            {{ old('gender', $lowongan->gender ?? '') == 'Laki-Laki' ? 'checked' : '' }}
                            class="text-orange-500 focus:ring-orange-500">
                        <span>Laki-Laki</span>
                    </label>
                    <label class="flex items-center space-x-2">
                        <input type="radio" name="gender" value="Perempuan"
                            {{ old('gender', $lowongan->gender ?? '') == 'Perempuan' ? 'checked' : '' }}
                            class="text-orange-500 focus:ring-orange-500">
                        <span>Perempuan</span>
                    </label>
                </div>
            </div>

            <!-- Umur -->
            <div class="mb-5">
                <label class="block text-sm font-medium text-gray-700 mb-1">Umur</label>
                <div class="flex items-center gap-3">
                    <input type="number" name="umur_min" value="{{ old('umur_min', $lowongan->umur_min ?? '') }}"
                        class="w-24 border border-gray-300 rounded-lg p-3 text-gray-800 focus:ring-orange-500 focus:border-orange-500"
                        placeholder="Min">
                    <span class="text-gray-600">-</span>
                    <input type="number" name="umur_max" value="{{ old('umur_max', $lowongan->umur_max ?? '') }}"
                        class="w-24 border border-gray-300 rounded-lg p-3 text-gray-800 focus:ring-orange-500 focus:border-orange-500"
                        placeholder="Max">
                </div>
            </div>

            <!-- Batas Lamaran -->
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Batas Waktu</label>
                <input type="date" name="batas_lamaran" value="{{ old('batas_lamaran', $lowongan->batas_lamaran ? $lowongan->batas_lamaran->format('Y-m-d') : '') }}"
                    class="border border-gray-300 rounded-lg p-3 text-gray-800 focus:ring-orange-500 focus:border-orange-500">
            </div>
        </div>

        <!-- Tombol -->
        <div class="flex justify-end mt-8 space-x-3">
            <a href="{{ route('perusahaan.lowongan.index') }}"
               class="bg-gray-300 text-gray-800 px-6 py-2.5 rounded-lg font-medium hover:bg-gray-400 transition">
                Batal
            </a>
            <button type="submit"
                class="bg-orange-500 text-white px-6 py-2.5 rounded-lg font-medium hover:bg-orange-600 transition">
                Perbarui
            </button>
        </div>
    </form>
</div>
@endsection
