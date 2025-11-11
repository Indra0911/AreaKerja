@extends('perusahaan.layouts.app')

@section('content')
<div class="max-w-6xl mx-auto px-8 py-8 bg-white min-h-screen mt-6 mb-10">
    <h2 class="text-lg font-semibold mb-6">Edit Profil Perusahaan</h2>

    <form action="{{ route('perusahaan.profil.update') }}" method="POST" enctype="multipart/form-data">
        @csrf

        <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
            {{-- Kolom Kiri --}}
            <div>
                {{-- Logo --}}
                <label class="block text-sm font-medium mb-1">Logo Perusahaan <span class="text-red-500">*</span></label>
                <div class="flex items-center gap-4 mb-4">
                    <img id="previewImage"
                         src="{{ $perusahaan->img_profile && $perusahaan->img_profile !== 'blank.png' ? asset('storage/' . $perusahaan->img_profile) : asset('img/blank.png') }}"
                         alt="Logo"
                         class="w-24 h-24 object-contain border rounded-md p-1 bg-gray-50">

                    <div class="flex flex-col gap-2">
                        {{-- Upload Button --}}
                        <label class="cursor-pointer inline-flex items-center border border-orange-500 text-orange-600 px-3 py-1 rounded-md text-sm hover:bg-orange-500 hover:text-white transition">
                            <input type="file" name="img_profile" class="hidden" accept="image/*" onchange="previewLogo(event)">
                            <i data-feather="upload" class="w-4 h-4 mr-1"></i> Upload
                        </label>

                        {{-- Remove Button --}}
                        <button type="button" onclick="removeLogo()" 
                            class="border border-gray-400 text-gray-600 px-3 py-1 rounded-md text-sm hover:bg-gray-100 transition">
                            Remove
                        </button>

                        {{-- Hidden field untuk tandai remove --}}
                        <input type="hidden" name="remove_img" id="remove_img" value="0">
                    </div>
                </div>

                {{-- Nama Perusahaan --}}
                <div class="mb-4">
                    <label class="block text-sm font-medium mb-1">Nama Perusahaan <span class="text-red-500">*</span></label>
                    <input type="text" name="namaPerusahaan" value="{{ old('namaPerusahaan', $perusahaan->namaPerusahaan) }}"
                        class="w-full border rounded-md px-3 py-2 text-sm focus:ring-orange-400 focus:border-orange-400">
                </div>

                {{-- Alamat --}}
                <div class="mb-4">
                    <label class="block text-sm font-medium mb-1">Alamat Perusahaan <span class="text-red-500">*</span></label>
                    <a href="{{ route('perusahaan.profil.alamat.index') }}"
                        class="block text-center bg-orange-500 hover:bg-orange-600 text-white font-medium rounded-md py-2 transition">
                        Atur Alamat
                    </a>
                </div>

                {{-- Badan Usaha --}}
                <div class="mb-4">
                    <label class="block text-sm font-medium mb-1">Badan Usaha <span class="text-red-500">*</span></label>
                    <select name="jenisPerusahaan" class="w-full border rounded-md px-3 py-2 text-sm focus:ring-orange-400 focus:border-orange-400">
                        <option value="">Pilih Badan Usaha</option>
                        @foreach (['Perusahaan Perseorangan', 'CV (Persekutuan Komanditer)', 'PT (Perusahaan Terbatas)', 'Perseoran (Perusahaan Terbatas Negara)'] as $jenis)
                            <option value="{{ $jenis }}" {{ old('jenisPerusahaan', $perusahaan->jenisPerusahaan) == $jenis ? 'selected' : '' }}>
                                {{ $jenis }}
                            </option>
                        @endforeach
                    </select>
                </div>

                {{-- Nama Usaha / Legalitas --}}
                <div class="mb-4">
                    <label class="block text-sm font-medium mb-1">Nama Usaha <span class="text-red-500">*</span></label>
                    <input type="text" name="legalitas" value="{{ old('legalitas', $perusahaan->legalitas) }}"
                        class="w-full border rounded-md px-3 py-2 text-sm focus:ring-orange-400 focus:border-orange-400">
                </div>

                {{-- Deskripsi --}}
                <div class="mb-4">
                    <label class="block text-sm font-medium mb-1">Deskripsi</label>
                    <textarea name="deskripsi" rows="3"
                        class="w-full border rounded-md px-3 py-2 text-sm focus:ring-orange-400 focus:border-orange-400">{{ old('deskripsi', $perusahaan->deskripsi) }}</textarea>
                </div>

                {{-- Visi & Misi --}}
                <div class="grid grid-cols-2 gap-4">
                    <div>
                        <label class="block text-sm font-medium mb-1">Visi</label>
                        <input type="text" name="visi" value="{{ old('visi', $perusahaan->visi) }}"
                            class="w-full border rounded-md px-3 py-2 text-sm focus:ring-orange-400 focus:border-orange-400">
                    </div>
                    <div>
                        <label class="block text-sm font-medium mb-1">Misi</label>
                        <input type="text" name="misi" value="{{ old('misi', $perusahaan->misi) }}"
                            class="w-full border rounded-md px-3 py-2 text-sm focus:ring-orange-400 focus:border-orange-400">
                    </div>
                </div>
            </div>

            {{-- Kolom Kanan --}}
            <div>
                <h3 class="text-md font-semibold border-b pb-2 mb-4">Kontak</h3>

                <div class="space-y-4">
                    <div>
                        <label class="block text-sm font-medium mb-1">Website</label>
                        <input type="text" name="websitePerusahaan" value="{{ old('websitePerusahaan', $perusahaan->websitePerusahaan) }}"
                            class="w-full border rounded-md px-3 py-2 text-sm focus:ring-orange-400 focus:border-orange-400">
                    </div>

                    <div>
                        <label class="block text-sm font-medium mb-1">Telepon</label>
                        <input type="text" name="teleponPerusahaan" value="{{ old('teleponPerusahaan', $perusahaan->teleponPerusahaan) }}"
                            class="w-full border rounded-md px-3 py-2 text-sm focus:ring-orange-400 focus:border-orange-400">
                    </div>

                    <div>
                        <label class="block text-sm font-medium mb-1">Whatsapp</label>
                        <input type="text" name="whatsapp" value="{{ old('whatsapp', $perusahaan->whatsapp) }}"
                            class="w-full border rounded-md px-3 py-2 text-sm focus:ring-orange-400 focus:border-orange-400">
                    </div>

                    <div>
                        <label class="block text-sm font-medium mb-1">Email</label>
                        <input type="email" name="email" value="{{ old('email', $perusahaan->user->email) }}"
                            class="w-full border rounded-md px-3 py-2 text-sm focus:ring-orange-400 focus:border-orange-400">
                    </div>
                </div>
            </div>
        </div>

        {{-- Tombol Aksi --}}
        <div class="flex justify-end gap-4 mt-8">
            <a href="{{ route('perusahaan.profil.index') }}"
                class="border border-gray-400 text-gray-700 px-5 py-2 rounded-md text-sm hover:bg-gray-100 transition">Batal</a>
            <button type="submit"
                class="bg-orange-500 hover:bg-orange-600 text-white px-5 py-2 rounded-md text-sm font-medium transition">
                Simpan
            </button>
        </div>
    </form>
</div>

{{-- Script Upload Preview --}}
<script>
    function previewLogo(event) {
        const img = document.getElementById('previewImage');
        img.src = URL.createObjectURL(event.target.files[0]);
        document.getElementById('remove_img').value = 0;
    }

    function removeLogo() {
        document.getElementById('previewImage').src = "{{ asset('img/blank.png') }}";
        document.querySelector('input[name="img_profile"]').value = '';
        document.getElementById('remove_img').value = 1;
    }
</script>
@endsection
