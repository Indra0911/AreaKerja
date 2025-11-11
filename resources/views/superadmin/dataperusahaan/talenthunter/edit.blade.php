@extends('superadmin.layouts.app')

@section('content')
    <!-- Header -->
    @include('superadmin.layouts.header', ['title' => 'Edit Data Talent Hunter'])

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

        <form action="{{ route('sa.dtcompeny.talenthunter.update', $talentHunter->id) }}" method="POST" class="space-y-4">
            @csrf
            @method('PUT')

            <!-- Nama Perusahaan -->
            <div class="bg-gray-50 p-4 rounded-lg">
                <h3 class="font-medium text-lg mb-3">Data Perusahaan</h3>
                <div class="grid grid-cols-1 gap-4">
                    <div>
                        <label class="block mb-1 font-medium">Nama Perusahaan<span class="text-red-500">*</span></label>
                        <input type="text" name="namaPerusahaan" value="{{ old('namaPerusahaan', $talentHunter->perusahaan->namaPerusahaan) }}" required
                            class="w-full border border-gray-300 rounded px-3 py-2 focus:outline-none focus:ring-2 focus:ring-orange-400">
                        @error('namaPerusahaan')
                            <span class="text-red-500 text-sm">{{ $message }}</span>
                        @enderror
                    </div>
                    
                    <div>
                        <label class="block mb-1 font-medium">Alamat<span class="text-red-500">*</span></label>
                        <textarea name="alamat" rows="2" required
                            class="w-full border border-gray-300 rounded px-3 py-2 focus:outline-none focus:ring-2 focus:ring-orange-400">{{ old('alamat', $talentHunter->alamat) }}</textarea>
                        @error('alamat')
                            <span class="text-red-500 text-sm">{{ $message }}</span>
                        @enderror
                    </div>
                    
                    <div>
                        <label class="block mb-1 font-medium">Email<span class="text-red-500">*</span></label>
                        <input type="email" name="email" value="{{ old('email', $talentHunter->perusahaan->user->email) }}" required
                            class="w-full border border-gray-300 rounded px-3 py-2 focus:outline-none focus:ring-2 focus:ring-orange-400">
                        @error('email')
                            <span class="text-red-500 text-sm">{{ $message }}</span>
                        @enderror
                    </div>
                    
                    <div>
                        <label class="block mb-1 font-medium">No. Telepon<span class="text-red-500">*</span></label>
                        <input type="text" name="no_tlp" value="{{ old('no_tlp', $talentHunter->perusahaan->user->no_tlp) }}" required
                            class="w-full border border-gray-300 rounded px-3 py-2 focus:outline-none focus:ring-2 focus:ring-orange-400">
                        @error('no_tlp')
                            <span class="text-red-500 text-sm">{{ $message }}</span>
                        @enderror
                    </div>
                    
                    <div>
                        <label class="block mb-1 font-medium">Deskripsi Perusahaan</label>
                        <textarea name="deskripsi_perusahaan" rows="3"
                            class="w-full border border-gray-300 rounded px-3 py-2 focus:outline-none focus:ring-2 focus:ring-orange-400">{{ old('deskripsi_perusahaan', $talentHunter->perusahaan->deskripsi) }}</textarea>
                        @error('deskripsi_perusahaan')
                            <span class="text-red-500 text-sm">{{ $message }}</span>
                        @enderror
                    </div>
                    
                    <div>
                        <label class="block mb-1 font-medium">Culture Perusahaan</label>
                        <textarea name="culture_perusahaan" rows="3"
                            class="w-full border border-gray-300 rounded px-3 py-2 focus:outline-none focus:ring-2 focus:ring-orange-400">{{ old('culture_perusahaan', $talentHunter->perusahaan->culture) }}</textarea>
                        @error('culture_perusahaan')
                            <span class="text-red-500 text-sm">{{ $message }}</span>
                        @enderror
                    </div>
                </div>
            </div>

            <!-- Kriteria Kandidat -->
            <div class="bg-gray-50 p-4 rounded-lg">
                <h3 class="font-medium text-lg mb-3">Kriteria Kandidat</h3>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div>
                        <label class="block mb-1 font-medium">Posisi yang dibutuhkan<span class="text-red-500">*</span></label>
                        <input type="text" name="posisi" value="{{ old('posisi', $talentHunter->posisi) }}" required
                            class="w-full border border-gray-300 rounded px-3 py-2 focus:outline-none focus:ring-2 focus:ring-orange-400">
                        @error('posisi')
                            <span class="text-red-500 text-sm">{{ $message }}</span>
                        @enderror
                    </div>
                    
                    <div>
                        <label class="block mb-1 font-medium">Gender<span class="text-red-500">*</span></label>
                        <div class="flex items-center gap-4">
                            <label class="flex items-center gap-1">
                                <input type="radio" name="gender" value="L" class="text-orange-500" {{ old('gender', $talentHunter->gender) == 'L' ? 'checked' : '' }}>
                                Laki-Laki
                            </label>
                            <label class="flex items-center gap-1">
                                <input type="radio" name="gender" value="P" class="text-orange-500" {{ old('gender', $talentHunter->gender) == 'P' ? 'checked' : '' }}>
                                Perempuan
                            </label>
                        </div>
                        @error('gender')
                            <span class="text-red-500 text-sm">{{ $message }}</span>
                        @enderror
                    </div>
                    
                    <div class="md:col-span-2">
                        <label class="block mb-1 font-medium">Gaji<span class="text-red-500">*</span></label>
                        <div class="flex items-center gap-2">
                            <input type="number" name="gaji_awal" placeholder="Min" value="{{ old('gaji_awal', $talentHunter->gaji_awal) }}" required
                                class="w-1/2 border border-gray-300 rounded px-3 py-2 focus:outline-none focus:ring-2 focus:ring-orange-400">
                            <input type="number" name="gaji_akhir" placeholder="Max" value="{{ old('gaji_akhir', $talentHunter->gaji_akhir) }}" required
                                class="w-1/2 border border-gray-300 rounded px-3 py-2 focus:outline-none focus:ring-2 focus:ring-orange-400">
                        </div>
                        @error('gaji_awal')
                            <span class="text-red-500 text-sm">{{ $message }}</span>
                        @enderror
                        @error('gaji_akhir')
                            <span class="text-red-500 text-sm">{{ $message }}</span>
                        @enderror
                    </div>
                </div>
            </div>

            <!-- Tombol -->
            <div class="flex justify-end gap-3 mt-6">
                <button type="submit"
                    class="bg-green-500 hover:bg-green-600 text-white px-4 py-2 rounded">Simpan</button>
                <a href="{{ route('sa.dtcompeny.talenthunter.index') }}"
                    class="bg-red-500 hover:bg-red-600 text-white px-4 py-2 rounded">Batal</a>
            </div>
        </form>
    </div>
@endsection