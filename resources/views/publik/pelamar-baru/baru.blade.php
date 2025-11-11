@extends('layouts.app')

@section('content')
<div class="min-h-screen flex flex-col justify-between bg-gray-100">

    <!-- Header -->
    <header class="bg-white shadow">
        <div class="max-w-7xl mx-auto flex justify-between items-center py-4 px-6">
            <div class="flex items-center space-x-2">
                <img src="{{ asset('img/logo.png') }}" alt="Logo" class="h-8">
                <span class="font-bold text-orange-500">areakerja.com</span>
            </div>
            <nav class="flex space-x-6 text-sm font-semibold">
                <a href="#" class="hover:text-orange-500">Beranda</a>
                <a href="#" class="hover:text-orange-500">Talent Hunter</a>
                <a href="#" class="hover:text-orange-500">Tips Kerja</a>
                <a href="#" class="text-orange-500">Daftar Kandidat</a>
                <a href="#" class="hover:text-orange-500">Pasang Lowongan</a>
            </nav>
            <div class="flex items-center space-x-3">
                <img src="{{ asset('img/user.png') }}" alt="User" class="h-10 w-10 rounded-full border">
            </div>
        </div>
    </header>

    <!-- Konten Utama -->
    <main class="flex-1 flex justify-center items-center">
        <div class="bg-white p-12 rounded-lg shadow-md max-w-2xl text-center">
            <div class="flex justify-center mb-6">
                <!-- Icon Gembok -->
                <svg xmlns="http://www.w3.org/2000/svg" class="h-20 w-20 text-gray-500" fill="none"
                    viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round"
                        d="M12 11c.828 0 1.5.672 1.5 1.5v3a1.5 1.5 0 01-3 0v-3c0-.828.672-1.5 1.5-1.5zm0-7a4 4 0 00-4 4v3h8V8a4 4 0 00-4-4z" />
                    <path stroke-linecap="round" stroke-linejoin="round"
                        d="M5 11h14a2 2 0 012 2v7a2 2 0 01-2 2H5a2 2 0 01-2-2v-7a2 2 0 012-2z" />
                </svg>
            </div>
            <p class="text-lg text-gray-700 font-medium">
                Anda harus menyelesaikan <span class="font-bold">pelatihan kandidat</span><br>
                agar bisa mengakses halaman ini
            </p>
        </div>
    </main>

    <!-- Footer -->
    <footer class="bg-orange-500 text-white mt-12">
        <div class="max-w-7xl mx-auto grid grid-cols-1 md:grid-cols-3 gap-6 py-8 px-6 text-sm">
            <div>
                <h2 class="font-bold text-lg">AK</h2>
                <p class="mt-2">Lamar Pekerjaan Kamu - Dengan waktu dan langkah yang cepat</p>
            </div>
            <div>
                <h2 class="font-bold text-lg">Kategori</h2>
                <ul class="mt-2 space-y-1">
                    <li><a href="#" class="hover:underline">Beranda</a></li>
                    <li><a href="#" class="hover:underline">Tips Kerja</a></li>
                    <li><a href="#" class="hover:underline">Provinsi Lainnya</a></li>
                    <li><a href="#" class="hover:underline">Pasang Lowongan</a></li>
                </ul>
            </div>
            <div>
                <h2 class="font-bold text-lg">Kontak Kami</h2>
                <form class="mt-2 flex">
                    <input type="email" placeholder="masukkan email"
                        class="flex-1 rounded-l-md px-3 py-2 text-black focus:outline-none">
                    <button class="bg-black px-4 py-2 rounded-r-md">Submit</button>
                </form>
            </div>
        </div>
        <div class="flex justify-between items-center px-6 py-4 border-t border-white/20 text-sm">
            <p>Get access in applying for your dream job</p>
            <div class="flex space-x-4">
                <a href="#" class="hover:text-black"><i class="fab fa-facebook"></i></a>
                <a href="#" class="hover:text-black"><i class="fab fa-instagram"></i></a>
                <a href="#" class="hover:text-black"><i class="fab fa-twitter"></i></a>
                <a href="#" class="hover:text-black"><i class="fab fa-linkedin"></i></a>
            </div>
            <p>Copyright © 2024 areakerja.com</p>
        </div>
    </footer>
</div>
@endsection
