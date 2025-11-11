@extends('superadmin.layouts.app')

@section('content')
    <!-- Header -->
    @include('superadmin.layouts.header', ['title' => 'Edit data Lowongan'])

    <div class="px-6 mt-6 pb-6 bg-gray-100 min-h-screen">
        <div class="bg-white rounded-lg shadow-md p-6">
            <form action="{{ route('sa.dtcompeny.lowongan.update', $lowongan->id) }}" method="POST">
                @csrf
                @method('PUT')

                <!-- Hidden field untuk perusahaan_id -->
                <input type="hidden" name="perusahaan_id" value="{{ $lowongan->perusahaan_id }}">

                <div class="grid grid-cols-2 gap-4 mb-4">
                    <!-- Judul -->
                    <div>
                        <label class="block text-sm font-medium mb-1">Judul <span class="text-red-500">*</span></label>
                        <input type="text" name="nama" value="{{ $lowongan->nama }}"
                            class="w-full border rounded-md px-3 py-2" required>
                        @error('nama')
                            <span class="text-red-500 text-xs">{{ $message }}</span>
                        @enderror
                    </div>

                    <!-- Alamat -->
                    <div>
                        <label class="block text-sm font-medium mb-1">Alamat <span class="text-red-500">*</span></label>
                        <input type="text" name="alamat" value="{{ $lowongan->alamat }}"
                            class="w-full border rounded-md px-3 py-2" required>
                        @error('alamat')
                            <span class="text-red-500 text-xs">{{ $message }}</span>
                        @enderror
                    </div>
                </div>

                <div class="grid grid-cols-4 gap-4 mb-4">
                    <!-- Jenis Lowongan -->
                    <div class="col-span-1">
                        <label class="block text-sm font-medium mb-1">Jenis Lowongan <span
                                class="text-red-500">*</span></label>
                        <select name="jenis" class="w-full border rounded-md px-3 py-2" required>
                            <option value="">Pilih Jenis Lowongan</option>
                            <option value="fulltime" {{ $lowongan->jenis == 'fulltime' ? 'selected' : '' }}>Full Time
                            </option>
                            <option value="parttime" {{ $lowongan->jenis == 'parttime' ? 'selected' : '' }}>Part Time
                            </option>
                            <option value="freelance" {{ $lowongan->jenis == 'freelance' ? 'selected' : '' }}>Freelance
                            </option>
                            <option value="internship" {{ $lowongan->jenis == 'internship' ? 'selected' : '' }}>Magang
                            </option>
                        </select>
                        @error('jenis')
                            <span class="text-red-500 text-xs">{{ $message }}</span>
                        @enderror
                    </div>

                    <!-- Gaji -->
                    <div class="col-span-3 grid grid-cols-4 gap-2 items-end">
                        <div class="col-span-1">
                            <label class="block text-sm font-medium mb-1">Gaji <span class="text-red-500">*</span></label>
                            <input type="number" name="gaji_awal" value="{{ $lowongan->gaji_awal }}"
                                class="w-full border rounded-md px-3 py-2" required>
                            @error('gaji_awal')
                                <span class="text-red-500 text-xs">{{ $message }}</span>
                            @enderror
                        </div>
                        <div class="text-center flex items-center justify-center">-</div>
                        <div class="col-span-1">
                            <input type="number" name="gaji_akhir" value="{{ $lowongan->gaji_akhir }}"
                                class="w-full border rounded-md px-3 py-2 mt-5" required>
                            @error('gaji_akhir')
                                <span class="text-red-500 text-xs">{{ $message }}</span>
                            @enderror
                        </div>
                        <div class="col-span-1">
                            <select name="label_gaji" class="w-full border rounded-md px-3 py-2 mt-5" required>
                                <option value="Bulan" {{ $lowongan->label_gaji == 'Bulan' ? 'selected' : '' }}>Bulan
                                </option>
                                <option value="Minggu" {{ $lowongan->label_gaji == 'Minggu' ? 'selected' : '' }}>Minggu
                                </option>
                                <option value="Hari" {{ $lowongan->label_gaji == 'Hari' ? 'selected' : '' }}>Hari
                                </option>
                                <option value="Jam" {{ $lowongan->label_gaji == 'Jam' ? 'selected' : '' }}>Jam</option>
                            </select>
                        </div>
                    </div>
                </div>

                <!-- Deskripsi -->
                <div class="mb-4">
                    <label class="block text-sm font-medium mb-1">Deskripsi <span class="text-red-500">*</span></label>
                    <textarea name="deskripsi" rows="4" class="w-full border rounded-md px-3 py-2" required>{{ $lowongan->deskripsi }}</textarea>
                    @error('deskripsi')
                        <span class="text-red-500 text-xs">{{ $message }}</span>
                    @enderror
                </div>

                <h2 class="font-semibold mb-2">Syarat Pekerjaan</h2>
                <!-- Pendidikan -->
                <div class="mb-3">
                    <label class="block text-sm font-medium mb-1">Pendidikan <span class="text-red-500">*</span></label>
                    <div class="flex flex-wrap gap-4">
                        @foreach (['SD', 'SMP', 'SMA', 'SMK', 'S1', 'S2', 'S3'] as $edu)
                            <label class="flex items-center gap-1">
                                <input type="radio" name="pendidikan" value="{{ $edu }}"
                                    {{ $lowongan->pendidikan == $edu ? 'checked' : '' }} required>
                                {{ $edu }}
                            </label>
                        @endforeach
                    </div>
                    @error('pendidikan')
                        <span class="text-red-500 text-xs">{{ $message }}</span>
                    @enderror
                </div>

                <!-- Jurusan -->
                <div class="mb-3">
                    <label class="block text-sm font-medium mb-1">Jurusan</label>
                    <input type="text" name="jurusan" value="{{ $lowongan->jurusan }}"
                        class="w-full border rounded-md px-3 py-2">
                    @error('jurusan')
                        <span class="text-red-500 text-xs">{{ $message }}</span>
                    @enderror
                </div>

                <!-- Gender -->
                <div class="mb-3">
                    <label class="block text-sm font-medium mb-1">Gender <span class="text-red-500">*</span></label>
                    <div class="flex gap-6">
                        @php
                            $selectedGenders = explode(', ', $lowongan->gender ?? '');
                        @endphp
                        <label class="flex items-center gap-1">
                            <input type="checkbox" name="gender[]" value="Laki-Laki"
                                {{ in_array('Laki-Laki', $selectedGenders) ? 'checked' : '' }}> Laki-Laki
                        </label>
                        <label class="flex items-center gap-1">
                            <input type="checkbox" name="gender[]" value="Perempuan"
                                {{ in_array('Perempuan', $selectedGenders) ? 'checked' : '' }}> Perempuan
                        </label>
                    </div>
                    @error('gender')
                        <span class="text-red-500 text-xs">{{ $message }}</span>
                    @enderror
                </div>

                <!-- Umur -->
                <div class="mb-3 flex items-center gap-2">
                    <label class="block text-sm font-medium mb-1">Umur <span class="text-red-500">*</span></label>
                    <input type="number" name="umur_min" value="{{ $lowongan->umur_min }}"
                        class="border rounded-md px-3 py-2 w-20" required>
                    <span>-</span>
                    <input type="number" name="umur_max" value="{{ $lowongan->umur_max }}"
                        class="border rounded-md px-3 py-2 w-20" required>
                    @error('umur_min')
                        <span class="text-red-500 text-xs">{{ $message }}</span>
                    @enderror
                    @error('umur_max')
                        <span class="text-red-500 text-xs">{{ $message }}</span>
                    @enderror
                </div>

                <!-- Batas Waktu -->
                <div class="mb-6">
                    <label class="block text-sm font-medium mb-1">Batas Waktu <span class="text-red-500">*</span></label>
                    <input type="date" name="batas_lamaran"
                        value="{{ $lowongan->batas_lamaran ? $lowongan->batas_lamaran->format('Y-m-d') : '' }}"
                        class="border rounded-md px-3 py-2" required>
                    @error('batas_lamaran')
                        <span class="text-red-500 text-xs">{{ $message }}</span>
                    @enderror
                </div>

                <!-- Paket Lowongan -->
                <div class="mb-6">
                    <label class="block text-sm font-medium mb-1">Paket Lowongan</label>
                    <select name="paket_id" class="w-full border rounded-md px-3 py-2">
                        <option value="">-- Pilih Paket --</option>
                        @foreach ($pakets as $paket)
                            <option value="{{ $paket->id }}"
                                {{ $lowongan->paket_id == $paket->id ? 'selected' : '' }}>{{ $paket->nama }}</option>
                        @endforeach
                    </select>
                    @error('paket_id')
                        <span class="text-red-500 text-xs">{{ $message }}</span>
                    @enderror
                </div>

                <!-- Rekomendasi -->
                <div class="mb-6">
                    <label class="flex items-center gap-2">
                        <input type="checkbox" name="rekomendasi" value="1"
                            {{ $lowongan->rekomendasi ? 'checked' : '' }}>
                        <span class="text-sm font-medium">Tampilkan sebagai rekomendasi</span>
                    </label>
                </div>

                <!-- Slug -->
                <div class="mb-6">
                    <label class="block text-sm font-medium mb-1">Slug (URL Friendly)</label>
                    <input type="text" name="slug" value="{{ $lowongan->slug }}"
                        class="w-full border rounded-md px-3 py-2">
                    @error('slug')
                        <span class="text-red-500 text-xs">{{ $message }}</span>
                    @enderror
                </div>

                <!-- Tombol -->
                <div class="flex gap-4">
                    <button type="submit" class="bg-orange-500 text-white px-6 py-2 rounded-md">Update</button>
                    <a href="{{ route('sa.dtcompeny.perusahaan.detail', $lowongan->perusahaan_id) }}"
                        class="border border-orange-500 text-orange-500 px-6 py-2 rounded-md">Batal</a>
                </div>
            </form>
        </div>
    </div>
@endsection

@push('scripts')
    <script>
        // Auto-generate slug from title
        document.querySelector('input[name="nama"]').addEventListener('input', function() {
            if (document.querySelector('input[name="slug"]').value === '') {
                var slug = this.value.toLowerCase()
                    .replace(/[^\w ]+/g, '')
                    .replace(/ +/g, '-');
                document.querySelector('input[name="slug"]').value = slug;
            }
        });
    </script>
@endpush
