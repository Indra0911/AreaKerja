@extends('superadmin.layouts.app')
@section('title', 'Edit Profil')
@section('content')

    <header class="flex justify-end items-center mb-6">
        @include('superadmin.layouts.header')
    </header>

    <div class="container mx-auto p-6">
        <h1 class="text-2xl font-bold mb-6">Edit Profile</h1>

        {{-- Notifikasi error --}}
        @if ($errors->any())
            <div class="bg-red-100 text-red-700 p-3 rounded mb-4">
                <ul class="list-disc list-inside text-sm">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route('sa.profil.update', $superadmin->id) }}" method="POST" enctype="multipart/form-data"
            class="bg-white border rounded-xl p-6 space-y-6 shadow">
            @csrf
            @method('PUT')

            {{-- Foto Profil --}}
            <div class="flex items-center w-full">
                {{-- Kiri: Foto + Nama --}}
                <div class="flex items-center gap-4">
                    <img class="w-20 h-20 rounded-full object-cover border"
                        src="{{ $superadmin->img_profile ? asset('storage/' . $superadmin->img_profile) : asset('img/non-profil.jpg') }}"
                        alt="Foto Profil">

                    <div>
                        <p class="font-semibold">{{ $superadmin->nama_lengkap }}</p>
                        <p class="text-gray-500 text-sm">{{ $superadmin->user->email ?? '-' }}</p>
                    </div>
                </div>

                {{-- Tombol Upload & Remove (dikasih jarak ml-6 dari email/username) --}}
                <div class="flex flex-col gap-2 w-28 ml-6">
                    {{-- Upload --}}
                    <label
                        class="flex items-center justify-center gap-2 px-3 py-1.5 bg-orange-500 text-white text-xs rounded-lg cursor-pointer hover:bg-orange-600 shadow">
                        <i data-feather="upload" class="w-3 h-3"></i> Upload
                        <input type="file" name="img_profile" class="hidden">
                    </label>

                    {{-- Remove --}}
                    <button type="button"
                        class="flex items-center justify-center gap-2 px-3 py-1.5 border border-orange-500 text-orange-500 text-xs rounded-lg hover:bg-orange-50 shadow">
                        <i data-feather="trash-2" class="w-3 h-3"></i> Remove
                    </button>
                </div>
            </div>







            {{-- Grid Form --}}
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                {{-- Email --}}
                <div>
                    <label class="block text-sm font-medium">Email</label>
                    <input type="email" name="email" value="{{ old('email', $superadmin->user->email ?? '') }}"
                        class="mt-1 w-full border rounded-md px-3 py-2">
                </div>

                {{-- Username --}}
                <div>
                    <label class="block text-sm font-medium">Username</label>
                    <input type="text" name="username" value="{{ old('username', $superadmin->user->username ?? '') }}"
                        class="mt-1 w-full border rounded-md px-3 py-2">
                </div>

                {{-- Nama Lengkap --}}
                <div>
                    <label class="block text-sm font-medium">Nama Lengkap</label>
                    <input type="text" name="nama_lengkap" value="{{ old('nama_lengkap', $superadmin->nama_lengkap) }}"
                        class="mt-1 w-full border rounded-md px-3 py-2">
                </div>

                {{-- Provinsi --}}
                <div>
                    <label class="block text-sm font-medium">Provinsi</label>
                    <select name="provinsi" class="mt-1 w-full border rounded-md px-3 py-2">
                        <option value="Yogyakarta"
                            {{ old('provinsi', $superadmin->provinsi) == 'Yogyakarta' ? 'selected' : '' }}>Yogyakarta
                        </option>
                        <option value="Jawa Tengah"
                            {{ old('provinsi', $superadmin->provinsi) == 'Jawa Tengah' ? 'selected' : '' }}>Jawa Tengah
                        </option>
                        <option value="Jawa Barat"
                            {{ old('provinsi', $superadmin->provinsi) == 'Jawa Barat' ? 'selected' : '' }}>Jawa Barat
                        </option>
                    </select>
                </div>

                {{-- Kota/Kabupaten --}}
                <div>
                    <label class="block text-sm font-medium">Kota/Kabupaten</label>
                    <select name="kota" class="mt-1 w-full border rounded-md px-3 py-2">
                        <option value="Sleman" {{ old('kota', $superadmin->kota) == 'Sleman' ? 'selected' : '' }}>Sleman
                        </option>
                        <option value="Yogyakarta" {{ old('kota', $superadmin->kota) == 'Yogyakarta' ? 'selected' : '' }}>
                            Yogyakarta</option>
                        <option value="Bantul" {{ old('kota', $superadmin->kota) == 'Bantul' ? 'selected' : '' }}>Bantul
                        </option>
                    </select>
                </div>

                {{-- Kecamatan --}}
                <div>
                    <label class="block text-sm font-medium">Kecamatan</label>
                    <select name="kecamatan" class="mt-1 w-full border rounded-md px-3 py-2">
                        <option value="Maguwoharjo"
                            {{ old('kecamatan', $superadmin->kecamatan) == 'Maguwoharjo' ? 'selected' : '' }}>Maguwoharjo
                        </option>
                        <option value="Depok" {{ old('kecamatan', $superadmin->kecamatan) == 'Depok' ? 'selected' : '' }}>
                            Depok</option>
                        <option value="Ngaglik"
                            {{ old('kecamatan', $superadmin->kecamatan) == 'Ngaglik' ? 'selected' : '' }}>Ngaglik</option>
                    </select>
                </div>

                {{-- Desa --}}
                <div>
                    <label class="block text-sm font-medium">Desa</label>
                    <input type="text" name="desa" value="{{ old('desa', $superadmin->desa) }}"
                        class="mt-1 w-full border rounded-md px-3 py-2">
                </div>

                {{-- Kode Pos --}}
                <div>
                    <label class="block text-sm font-medium">Kode Pos</label>
                    <input type="text" name="kode_pos" value="{{ old('kode_pos', $superadmin->kode_pos) }}"
                        class="mt-1 w-full border rounded-md px-3 py-2">
                </div>
            </div>

            {{-- Detail Alamat --}}
            <div>
                <label class="block text-sm font-medium">Detail Lainnya</label>
                <input type="text" name="detail_alamat" value="{{ old('detail_alamat', $superadmin->detail_alamat) }}"
                    class="mt-1 w-full border rounded-md px-3 py-2">
            </div>

            {{-- Tombol --}}
            <div class="flex gap-3 justify-end">
                <button type="submit" class="px-6 py-2 bg-orange-500 text-white rounded-lg hover:bg-orange-600">
                    Simpan
                </button>
                <a href="{{ route('sa.profil.index') }}"
                    class="px-6 py-2 border border-orange-500 text-orange-500 rounded-lg hover:bg-orange-50">
                    Batal
                </a>
            </div>
        </form>
    </div>
@endsection
