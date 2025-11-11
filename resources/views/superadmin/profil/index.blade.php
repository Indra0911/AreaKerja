@extends('superadmin.layouts.app')

@section('title', 'Profil Saya')

@section('content')
<header class="flex justify-end items-center mb-6">
    @include('superadmin.layouts.header')
</header>
<div class="container mx-auto ">
    <h1 class="text-2xl font-bold mb-6 flex items-start">Profil Saya</h1>

    <div class="bg-white shadow rounded-xl p-6 space-y-6">
        {{-- Foto Profil --}}
        <div class="flex items-center gap-4">
            {{-- <img class="w-24 h-24 rounded-full object-cover border"
                 src="{{ $superadmin->img_profile ? asset('storage/'.$superadmin->img_profile) : asset('img/non-profil.jpg') }}"
                 alt="Foto Profil"> --}}
            <div>
                <h2 class="text-xl font-semibold">{{ $superadmin->user->username ?? '-' }}</h2>
                <p class="text-gray-600">{{ $superadmin->user->email ?? '-' }}</p>
            </div>
        </div>

        {{-- Data Profil (Readonly Input) --}}
        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            <div>
                <label class="block text-sm font-medium text-gray-700">Email</label>
                <input type="text" value="{{ $superadmin->user->email ?? '-' }}" disabled
                       class="mt-1 w-full border rounded-lg px-3 py-2 bg-gray-100 text-gray-700">
            </div>
            
            <div>
                <label class="block text-sm font-medium text-gray-700">Username</label>
                <input type="text" value="{{ $superadmin->user->username ?? '-' }}" disabled
                       class="mt-1 w-full border rounded-lg px-3 py-2 bg-gray-100 text-gray-700">
            </div>
            
            <div>
                <label class="block text-sm font-medium text-gray-700">Nama Lengkap</label>
                <input type="text" value="{{ $superadmin->nama_lengkap ?? '-' }}" disabled
                       class="mt-1 w-full border rounded-lg px-3 py-2 bg-gray-100 text-gray-700">
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700">Provinsi</label>
                <input type="text" value="{{ $superadmin->provinsi ?? '-' }}" disabled
                       class="mt-1 w-full border rounded-lg px-3 py-2 bg-gray-100 text-gray-700">
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700">Kota</label>
                <input type="text" value="{{ $superadmin->kota ?? '-' }}" disabled
                       class="mt-1 w-full border rounded-lg px-3 py-2 bg-gray-100 text-gray-700">
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700">Kecamatan</label>
                <input type="text" value="{{ $superadmin->kecamatan ?? '-' }}" disabled
                       class="mt-1 w-full border rounded-lg px-3 py-2 bg-gray-100 text-gray-700">
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700">Desa</label>
                <input type="text" value="{{ $superadmin->desa ?? '-' }}" disabled
                       class="mt-1 w-full border rounded-lg px-3 py-2 bg-gray-100 text-gray-700">
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700">Kode Pos</label>
                <input type="text" value="{{ $superadmin->kode_pos ?? '-' }}" disabled
                       class="mt-1 w-full border rounded-lg px-3 py-2 bg-gray-100 text-gray-700">
            </div>
            <div class="md:col-span-2">
                <label class="block text-sm font-medium text-gray-700">Detail Alamat</label>
                <textarea disabled rows="3"
                          class="mt-1 w-full border rounded-lg px-3 py-2 bg-gray-100 text-gray-700">{{ $superadmin->detail_alamat ?? '-' }}</textarea>
            </div>
        </div>

        {{-- Tombol Edit --}}
        <div class="flex justify-center mt-6">
            <a href="{{ route('sa.profil.edit', $superadmin->id) }}"
               class="px-6 py-2 bg-orange-500 text-white rounded-lg hover:bg-orange-600">
                Edit Profil
            </a>
        </div>
    </div>
</div>
@endsection
