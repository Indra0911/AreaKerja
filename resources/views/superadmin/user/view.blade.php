@extends('superadmin.layouts.app')

@section('title', 'Detail User')

@section('content')
    <!-- Header -->
    @include('superadmin.layouts.header', ['title' => 'Detail User'])

    <div class="min-h-screen mt-6 bg-gray-50">
        <div class="w-full bg-white border border-gray-300 rounded-md shadow-md p-8">

            <!-- Judul -->
            <h2 class="text-center font-semibold text-xl mb-6">Detail User</h2>

            <!-- Foto Profil -->
            <div class="flex justify-center mb-8">
                <div class="w-28 h-28 rounded-full bg-gray-200 overflow-hidden border border-gray-300">
                    <img src="{{ optional($user->getRoleRecord())->img_profile
                        ? Storage::url(optional($user->getRoleRecord())->img_profile)
                        : asset('images/default-profile.png') }}"
                        alt="Profile Picture" class="w-full h-full object-cover" />
                </div>
            </div>

            <!-- Informasi Dasar -->
            <div class="space-y-6">
                <h3 class="font-semibold text-lg border-b pb-2">Informasi Dasar</h3>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div>
                        <label class="font-semibold text-sm mb-1 block text-gray-600">Email</label>
                        <p class="p-3 bg-gray-50 rounded-md border border-gray-200">{{ $user->email }}</p>
                    </div>
                    <div>
                        <label class="font-semibold text-sm mb-1 block text-gray-600">Username</label>
                        <p class="p-3 bg-gray-50 rounded-md border border-gray-200">{{ $user->username }}</p>
                    </div>
                </div>
                <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                    <div>
                        <label class="font-semibold text-sm mb-1 block text-gray-600">Nama Lengkap</label>
                        <p class="p-3 bg-gray-50 rounded-md border border-gray-200">
                            {{ optional($user->getRoleRecord())->nama_lengkap ??
                                (optional($user->getRoleRecord())->nama_pelamar ?? (optional($user->getRoleRecord())->namaPerusahaan ?? '-')) }}
                        </p>
                    </div>
                    <div>
                        <label class="font-semibold text-sm mb-1 block text-gray-600">Role</label>
                        <p class="p-3 bg-gray-50 rounded-md border border-gray-200">
                            <span
                                class="inline-block px-3 py-1 text-sm font-semibold rounded-full 
                            @if ($user->role == 'superadmin') bg-purple-100 text-purple-800
                            @elseif($user->role == 'admin') bg-blue-100 text-blue-800
                            @elseif($user->role == 'finance') bg-green-100 text-green-800
                            @elseif($user->role == 'perusahaan') bg-yellow-100 text-yellow-800
                            @elseif($user->role == 'pelamar') bg-pink-100 text-pink-800 @endif">
                                {{ ucfirst($user->role) }}
                            </span>
                        </p>
                    </div>
                    <div>
                        <label class="font-semibold text-sm mb-1 block text-gray-600">Status</label>
                        <p class="p-3 bg-gray-50 rounded-md border border-gray-200">
                            @if ($user->email_verified_at)
                                <span
                                    class="inline-block px-3 py-1 text-sm font-semibold rounded-full bg-green-100 text-green-800">Aktif</span>
                            @else
                                <span
                                    class="inline-block px-3 py-1 text-sm font-semibold rounded-full bg-red-100 text-red-800">Belum
                                    Verifikasi</span>
                            @endif
                        </p>
                    </div>
                </div>
            </div>

            <!-- Alamat -->
            <div class="space-y-6 mt-8">
                <h3 class="font-semibold text-lg border-b pb-2">Alamat</h3>
                <div class="grid grid-cols-1 md:grid-cols-4 gap-6">
                    <div>
                        <label class="font-semibold text-sm mb-1 block text-gray-600">Provinsi</label>
                        @if ($user->role == 'perusahaan' && $user->perusahaan && $user->perusahaan->alamats->first())
                            <p class="p-3 bg-gray-50 rounded-md border border-gray-200">
                                {{ $user->perusahaan->alamats->first()->provinsi }}</p>
                        @elseif($user->role == 'pelamar' && $user->pelamar && $user->pelamar->alamatPelamar->first())
                            <p class="p-3 bg-gray-50 rounded-md border border-gray-200">
                                {{ $user->pelamar->alamatPelamar->first()->provinsi }}</p>
                        @else
                            <p class="p-3 bg-gray-50 rounded-md border border-gray-200">
                                {{ $user->getRoleRecord()->provinsi ?? '-' }}</p>
                        @endif
                    </div>
                    <div>
                        <label class="font-semibold text-sm mb-1 block text-gray-600">Kota/Kabupaten</label>
                        @if ($user->role == 'perusahaan' && $user->perusahaan && $user->perusahaan->alamats->first())
                            <p class="p-3 bg-gray-50 rounded-md border border-gray-200">
                                {{ $user->perusahaan->alamats->first()->kota }}</p>
                        @elseif($user->role == 'pelamar' && $user->pelamar && $user->pelamar->alamatPelamar->first())
                            <p class="p-3 bg-gray-50 rounded-md border border-gray-200">
                                {{ $user->pelamar->alamatPelamar->first()->kota }}</p>
                        @else
                            <p class="p-3 bg-gray-50 rounded-md border border-gray-200">
                                {{ $user->getRoleRecord()->kota ?? '-' }}</p>
                        @endif
                    </div>
                    <div>
                        <label class="font-semibold text-sm mb-1 block text-gray-600">Kecamatan</label>
                        @if ($user->role == 'perusahaan' && $user->perusahaan && $user->perusahaan->alamats->first())
                            <p class="p-3 bg-gray-50 rounded-md border border-gray-200">
                                {{ $user->perusahaan->alamats->first()->kecamatan }}</p>
                        @elseif($user->role == 'pelamar' && $user->pelamar && $user->pelamar->alamatPelamar->first())
                            <p class="p-3 bg-gray-50 rounded-md border border-gray-200">
                                {{ $user->pelamar->alamatPelamar->first()->kecamatan }}</p>
                        @else
                            <p class="p-3 bg-gray-50 rounded-md border border-gray-200">
                                {{ $user->getRoleRecord()->kecamatan ?? '-' }}</p>
                        @endif
                    </div>
                    <div>
                        <label class="font-semibold text-sm mb-1 block text-gray-600">Kode Pos</label>
                        @if ($user->role == 'perusahaan' && $user->perusahaan && $user->perusahaan->alamats->first())
                            <p class="p-3 bg-gray-50 rounded-md border border-gray-200">
                                {{ $user->perusahaan->alamats->first()->kode_pos }}</p>
                        @elseif($user->role == 'pelamar' && $user->pelamar && $user->pelamar->alamatPelamar->first())
                            <p class="p-3 bg-gray-50 rounded-md border border-gray-200">
                                {{ $user->pelamar->alamatPelamar->first()->kode_pos }}</p>
                        @else
                            <p class="p-3 bg-gray-50 rounded-md border border-gray-200">
                                {{ $user->getRoleRecord()->kode_pos ?? '-' }}</p>
                        @endif
                    </div>
                </div>
                <div>
                    <label class="font-semibold text-sm mb-1 block text-gray-600">Alamat Lengkap</label>
                    @if ($user->role == 'perusahaan' && $user->perusahaan && $user->perusahaan->alamats->first())
                        <p class="p-3 bg-gray-50 rounded-md border border-gray-200">
                            {{ $user->perusahaan->alamats->first()->detail }}</p>
                    @elseif($user->role == 'pelamar' && $user->pelamar && $user->pelamar->alamatPelamar->first())
                        <p class="p-3 bg-gray-50 rounded-md border border-gray-200">
                            {{ $user->pelamar->alamatPelamar->first()->detail }}</p>
                    @else
                        <p class="p-3 bg-gray-50 rounded-md border border-gray-200">
                            {{ $user->getRoleRecord()->detail_alamat ?? '-' }}</p>
                    @endif
                </div>
            </div>

            <!-- Tombol Aksi -->
            <div class="flex justify-center space-x-8 mt-10">
                <a href="{{ route('sa.user.edit', $user->id) }}"
                    class="bg-blue-600 text-white rounded-md px-10 py-3 font-semibold hover:bg-blue-700 transition">Edit</a>
                <a href="{{ route('sa.user.index') }}"
                    class="bg-gray-600 text-white rounded-md px-10 py-3 font-semibold hover:bg-gray-700 transition">Kembali</a>
            </div>
        </div>
    </div>
@endsection
