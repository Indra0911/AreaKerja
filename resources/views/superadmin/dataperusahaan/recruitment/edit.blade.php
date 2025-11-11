{{-- resources/views/superadmin/pelamar/edit.blade.php --}}
@extends('superadmin.layouts.app')

@section('content')
    <!-- Header -->
    @include('superadmin.layouts.header', ['title' => 'Edit pelamar'])

    <div class="p-6 mt-6 flex justify-center">
        <div class="w-full max-w-3xl bg-white rounded-xl shadow-md p-6">

            <!-- Foto & Tombol -->
            <div class="flex items-center space-x-4 mb-6">
                <img src="https://via.placeholder.com/80" alt="Foto Profil" class="w-20 h-20 rounded-full object-cover border">
                <div class="flex space-x-2">
                    <button class="bg-orange-500 text-white px-4 py-1 rounded hover:bg-orange-600">Upload</button>
                    <button class="bg-gray-200 text-gray-700 px-4 py-1 rounded hover:bg-gray-300">Hapus</button>
                </div>
            </div>

            <!-- Form -->
            <form action="#" method="POST" class="space-y-4">
                @csrf
                <div>
                    <label class="block text-sm font-medium mb-1">User ID</label>
                    <input type="text" value="743589000" class="w-full border rounded px-3 py-2">
                </div>
                <div>
                    <label class="block text-sm font-medium mb-1">Email</label>
                    <input type="email" value="bambang@gmail.com" class="w-full border rounded px-3 py-2">
                </div>
                <div>
                    <label class="block text-sm font-medium mb-1">Username</label>
                    <input type="text" value="Bambang_Kurnia" class="w-full border rounded px-3 py-2">
                </div>
                <div>
                    <label class="block text-sm font-medium mb-1">Nama Lengkap</label>
                    <input type="text" value="Bambang Kurnia" class="w-full border rounded px-3 py-2">
                </div>
                <div>
                    <label class="block text-sm font-medium mb-1">Jenis Kelamin</label>
                    <div class="flex items-center space-x-4">
                        <label class="flex items-center space-x-1">
                            <input type="radio" name="gender" checked> <span>Laki-Laki</span>
                        </label>
                        <label class="flex items-center space-x-1">
                            <input type="radio" name="gender"> <span>Perempuan</span>
                        </label>
                    </div>
                </div>
                <div>
                    <label class="block text-sm font-medium mb-1">Alamat</label>
                    <input type="text" value="Jl. Ketandan RT10 No.80" class="w-full border rounded px-3 py-2">
                </div>
                <div>
                    <label class="block text-sm font-medium mb-1">No.Telepon</label>
                    <input type="text" value="081356535021" class="w-full border rounded px-3 py-2">
                </div>

                <div>
                    <label class="block text-sm font-medium mb-1">Pendidikan</label>
                    <textarea class="w-full border rounded px-3 py-2 h-20">Universitas Amikom Yogyakarta (2020 - 2024)
SMA Negeri Yogyakarta (2018 - 2020)</textarea>
                </div>
                <div>
                    <label class="block text-sm font-medium mb-1">Organisasi</label>
                    <textarea class="w-full border rounded px-3 py-2 h-20">Organisasi Mahasiswa (2019 - 2022)</textarea>
                </div>
                <div>
                    <label class="block text-sm font-medium mb-1">Pengalaman Kerja</label>
                    <textarea class="w-full border rounded px-3 py-2 h-20">Front-End Developer - Seven Inc (2022 - Sekarang)</textarea>
                </div>
                <div>
                    <label class="block text-sm font-medium mb-1">Skill</label>
                    <textarea class="w-full border rounded px-3 py-2 h-20">HTML, CSS, JavaScript, Laravel</textarea>
                </div>

                <!-- Social Media -->
                <h3 class="font-semibold text-gray-700 mt-6">Social Media</h3>
                <div>
                    <label class="block text-sm font-medium mb-1">Instagram</label>
                    <input type="text" value="@bambang_kurnia" class="w-full border rounded px-3 py-2">
                </div>
                <div>
                    <label class="block text-sm font-medium mb-1">LinkedIn</label>
                    <input type="text" value="bambang-kurnia" class="w-full border rounded px-3 py-2">
                </div>
                <div>
                    <label class="block text-sm font-medium mb-1">Website</label>
                    <input type="text" value="www.bambangkurnia.com" class="w-full border rounded px-3 py-2">
                </div>
                <div>
                    <label class="block text-sm font-medium mb-1">Twitter</label>
                    <input type="text" value="@bambang_kurnia" class="w-full border rounded px-3 py-2">
                </div>

                <!-- Buttons -->
                <div class="flex justify-center space-x-4 mt-6">
                    <button type="submit"
                        class="bg-orange-500 text-white px-6 py-2 rounded hover:bg-orange-600">Simpan</button>
                    <button type="reset"
                        class="bg-gray-200 text-gray-700 px-6 py-2 rounded hover:bg-gray-300">Batal</button>
                </div>
            </form>
        </div>
    </div>
@endsection
