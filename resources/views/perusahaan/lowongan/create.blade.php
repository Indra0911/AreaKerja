@extends('perusahaan.layouts.app')

@section('content')
<div class="max-w-4xl mx-auto mt-10 mb-10 bg-white border border-gray-200 rounded-2xl shadow-sm p-10">
    
    {{-- Header Perusahaan --}}
    <div class="flex items-center space-x-4 mb-8 border-b border-gray-300 pb-4">
        <img src="{{ asset('img/logo_seveninc.webp') }}" alt="Logo" class="w-14 h-14 object-contain">
        <div>
            <h2 class="text-lg font-bold text-gray-900">Seven_Inc</h2>
            <p class="text-sm text-gray-600">Jasa TI dan Konsultan TI</p>
            <p class="text-xs text-gray-500">Jakarta Timur, DKI Jakarta, Indonesia</p>
        </div>
    </div>

    {{-- Judul Halaman --}}
    <h2 class="text-xl font-semibold text-gray-800 mb-8">Tambah Lowongan</h2>

    <form action="{{ route('perusahaan.lowongan.store') }}" method="POST">
        @csrf

        <!-- Judul dan Alamat -->
        <div class="grid grid-cols-2 gap-8 mb-6">
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Judul <span class="text-red-500">*</span></label>
                <input type="text" name="nama" class="w-full border border-gray-300 rounded-lg p-3 text-gray-800 focus:ring-orange-500 focus:border-orange-500" placeholder="Contoh: Staff IT Support" required>
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Alamat <span class="text-red-500">*</span></label>
                <input type="text" name="alamat" class="w-full border border-gray-300 rounded-lg p-3 text-gray-800 focus:ring-orange-500 focus:border-orange-500" placeholder="Pilih alamat perusahaan" required>
            </div>
        </div>

        <!-- Jenis Lowongan & Gaji -->
        <div class="grid grid-cols-4 gap-4 mb-6">
            <div class="col-span-1">
                <label class="block text-sm font-medium text-gray-700 mb-1">Jenis Lowongan</label>
                <select name="jenis" class="w-full border border-gray-300 rounded-lg p-3 text-gray-800 focus:ring-orange-500 focus:border-orange-500">
                    <option value="Full Time">Full Time</option>
                    <option value="Part Time">Part Time</option>
                    <option value="Magang">Magang</option>
                </select>
            </div>

            <div class="col-span-3">
                <label class="block text-sm font-medium text-gray-700 mb-1">Gaji</label>
                <div class="grid grid-cols-5 gap-2">
                    <input type="number" name="gaji_awal" class="col-span-2 border border-gray-300 rounded-lg p-3 text-gray-800 focus:ring-orange-500 focus:border-orange-500" placeholder="Rp Awal">
                    <input type="number" name="gaji_akhir" class="col-span-2 border border-gray-300 rounded-lg p-3 text-gray-800 focus:ring-orange-500 focus:border-orange-500" placeholder="Rp Akhir">
                    <select name="label_gaji" class="col-span-1 border border-gray-300 rounded-lg p-3 text-gray-800 focus:ring-orange-500 focus:border-orange-500">
                        <option value="Bulan">Bulan</option>
                        <option value="Minggu">Minggu</option>
                        <option value="Hari">Hari</option>
                    </select>
                </div>
            </div>
        </div>

        <!-- Deskripsi -->
        <div class="mb-8">
            <label class="block text-sm font-medium text-gray-700 mb-1">Deskripsi</label>
            <textarea name="deskripsi" rows="5" class="w-full border border-gray-300 rounded-lg p-3 text-gray-800 focus:ring-orange-500 focus:border-orange-500" placeholder="Deskripsi pekerjaan secara detail..."></textarea>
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
                            <input type="radio" name="pendidikan" value="{{ $pend }}" class="text-orange-500 focus:ring-orange-500">
                            <span>{{ $pend }}</span>
                        </label>
                    @endforeach
                </div>
            </div>

            <!-- Jurusan -->
            <div class="mb-5">
                <label class="block text-sm font-medium text-gray-700 mb-1">Jurusan</label>
                <input type="text" name="jurusan" class="w-full border border-gray-300 rounded-lg p-3 text-gray-800 focus:ring-orange-500 focus:border-orange-500" placeholder="Jurusan yang dibutuhkan">
            </div>

            <!-- Gender -->
            <div class="mb-5">
                <label class="block text-sm font-medium text-gray-700 mb-1">Gender</label>
                <div class="flex items-center gap-6 text-sm text-gray-700">
                    <label class="flex items-center space-x-2">
                        <input type="radio" name="gender" value="Laki-Laki" class="text-orange-500 focus:ring-orange-500">
                        <span>Laki-Laki</span>
                    </label>
                    <label class="flex items-center space-x-2">
                        <input type="radio" name="gender" value="Perempuan" class="text-orange-500 focus:ring-orange-500">
                        <span>Perempuan</span>
                    </label>
                </div>
            </div>

            <!-- Umur -->
            <div class="mb-5">
                <label class="block text-sm font-medium text-gray-700 mb-1">Umur</label>
                <div class="flex items-center gap-3">
                    <input type="number" name="umur_min" class="w-24 border border-gray-300 rounded-lg p-3 text-gray-800 focus:ring-orange-500 focus:border-orange-500" placeholder="Min">
                    <span class="text-gray-600">-</span>
                    <input type="number" name="umur_max" class="w-24 border border-gray-300 rounded-lg p-3 text-gray-800 focus:ring-orange-500 focus:border-orange-500" placeholder="Max">
                </div>
            </div>

            <!-- Batas Lamaran -->
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Batas Waktu</label>
                <input type="date" name="batas_lamaran" class="border border-gray-300 rounded-lg p-3 text-gray-800 focus:ring-orange-500 focus:border-orange-500">
            </div>
        </div>

        <!-- Tombol -->
        <div class="flex justify-end mt-8 space-x-3">
            <a href="{{ route('perusahaan.lowongan.index') }}" class="bg-gray-300 text-gray-800 px-6 py-2.5 rounded-lg font-medium hover:bg-gray-400 transition">Batal</a>
            <button type="submit" class="bg-orange-500 text-white px-6 py-2.5 rounded-lg font-medium hover:bg-orange-600 transition">Simpan</button>
        </div>
    </form>
</div>
@endsection
