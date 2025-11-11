@extends('superadmin.layouts.app')

@section('title', 'Tambah User')

@section('content')
    <!-- Header -->
    @include('superadmin.layouts.header', ['title' => 'Tambah User'])

    <div class="min-h-screen mt-6 bg-gray-50">
        <div class="w-full bg-white border border-gray-300 rounded-md shadow-md p-8">


            <!-- Form -->
            <form action="{{ route('sa.user.store') }}" method="POST" enctype="multipart/form-data" class="space-y-6">
                @csrf

                <!-- Upload Foto Profil -->
                <div class="flex justify-center mb-8">
                    <div class="relative w-28 h-28 rounded-full bg-gray-200 overflow-hidden border border-gray-300">
                        <img id="profilePreview" src="https://via.placeholder.com/100" alt="Profile Picture"
                            class="w-full h-full object-cover" />
                        <input type="file" id="profileImage" name="img_profile" accept="image/*"
                            class="absolute inset-0 opacity-0 cursor-pointer" />
                    </div>
                </div>

                <!-- Baris 1 -->
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div>
                        <label class="font-semibold text-sm mb-1 block">Email <span class="text-red-600">*</span></label>
                        <input type="email" name="email"
                            class="w-full border border-gray-300 rounded-md p-3 focus:outline-none focus:ring-2 focus:ring-orange-500"
                            required />
                        @error('email')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>
                    <div>
                        <label class="font-semibold text-sm mb-1 block">Username <span class="text-red-600">*</span></label>
                        <input type="text" name="username"
                            class="w-full border border-gray-300 rounded-md p-3 focus:outline-none focus:ring-2 focus:ring-orange-500"
                            required />
                        @error('username')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>
                </div>

                <!-- Baris 2 -->
                <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                    <div>
                        <label class="font-semibold text-sm mb-1 block">Nama Lengkap <span
                                class="text-red-600">*</span></label>
                        <input type="text" name="nama_lengkap"
                            class="w-full border border-gray-300 rounded-md p-3 focus:outline-none focus:ring-2 focus:ring-orange-500"
                            required />
                        @error('nama_lengkap')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>
                    <div>
                        <label class="font-semibold text-sm mb-1 block">Role <span class="text-red-600">*</span></label>
                        <select name="role"
                            class="w-full border border-gray-300 rounded-md p-3 focus:outline-none focus:ring-2 focus:ring-orange-500"
                            required>
                            <option value="">Pilih Role</option>
                            <option value="superadmin">Superadmin</option>
                            <option value="admin">Admin</option>
                            <option value="finance">Finance</option>
                            <option value="perusahaan">Perusahaan</option>
                            <option value="pelamar">Pelamar</option>
                        </select>
                        @error('role')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>
                    <div>
                        <label class="font-semibold text-sm mb-1 block">Password <span class="text-red-600">*</span></label>
                        <input type="password" name="password"
                            class="w-full border border-gray-300 rounded-md p-3 focus:outline-none focus:ring-2 focus:ring-orange-500"
                            required />
                        @error('password')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>
                </div>

                <!-- Alamat -->
                <div class="space-y-6">
                    <h3 class="font-semibold text-lg border-b pb-2">Alamat</h3>
                    <div class="grid grid-cols-1 md:grid-cols-4 gap-6">
                        <div>
                            <label class="font-semibold text-sm mb-1 block">Provinsi <span
                                    class="text-red-600">*</span></label>
                            <input type="text" name="provinsi"
                                class="w-full border border-gray-300 rounded-md p-3 focus:outline-none focus:ring-2 focus:ring-orange-500"
                                required />
                            @error('provinsi')
                                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>
                        <div>
                            <label class="font-semibold text-sm mb-1 block">Kota/Kabupaten <span
                                    class="text-red-600">*</span></label>
                            <input type="text" name="kota"
                                class="w-full border border-gray-300 rounded-md p-3 focus:outline-none focus:ring-2 focus:ring-orange-500"
                                required />
                            @error('kota')
                                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>
                        <div>
                            <label class="font-semibold text-sm mb-1 block">Kecamatan <span
                                    class="text-red-600">*</span></label>
                            <input type="text" name="kecamatan"
                                class="w-full border border-gray-300 rounded-md p-3 focus:outline-none focus:ring-2 focus:ring-orange-500"
                                required />
                            @error('kecamatan')
                                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>
                        <div>
                            <label class="font-semibold text-sm mb-1 block">Kode Pos <span
                                    class="text-red-600">*</span></label>
                            <input type="text" name="kode_pos"
                                class="w-full border border-gray-300 rounded-md p-3 focus:outline-none focus:ring-2 focus:ring-orange-500"
                                required />
                            @error('kode_pos')
                                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>
                    </div>
                    <div>
                        <label class="font-semibold text-sm mb-1 block">Alamat Lengkap <span
                                class="text-red-600">*</span></label>
                        <input type="text" name="detail_alamat"
                            class="w-full border border-gray-300 rounded-md p-3 focus:outline-none focus:ring-2 focus:ring-orange-500"
                            required />
                        @error('detail_alamat')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>
                </div>

                <!-- Tombol -->
                <div class="flex justify-center space-x-8 mt-8">
                    <button type="submit"
                        class="bg-green-600 text-white rounded-md px-10 py-3 font-semibold hover:bg-green-700 transition">
                        Simpan
                    </button>

                    <a href="{{ route('sa.user.index') }}"
                        class="bg-red-600 text-white rounded-md px-10 py-3 font-semibold hover:bg-red-700 transition">Batal</a>
                </div>
            </form>
        </div>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            // Preview gambar
            const inputFile = document.getElementById('profileImage');
            const previewImg = document.getElementById('profilePreview');

            inputFile.addEventListener('change', function(event) {
                const file = event.target.files[0];
                if (file) {
                    const reader = new FileReader();
                    reader.onload = e => previewImg.src = e.target.result;
                    reader.readAsDataURL(file);
                }
            });
        });
    </script>
@endsection
