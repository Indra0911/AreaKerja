@extends('superadmin.layouts.app')

@section('content')
    <!-- Header -->
    @include('superadmin.layouts.header', ['title' => 'Pengaturan'])

    <div class="p-6 bg-white mt-6 min-h-screen">

        <!-- Header -->
        <div class="flex items-center justify-between mb-10">
            <h1 class="text-2xl font-semibold text-black">Pengaturan</h1>
        </div>

        <!-- Form Ganti Password -->
        <div class="w-full max-w-5xl mx-auto bg-white border border-gray-200 rounded-lg p-8 shadow-md">
            <!-- Judul lebih lebar -->
            <h2 class="bg-orange-500 text-white font-semibold px-10 py-4 rounded-t-md w-fit text-xl mb-8">
                Ganti Password
            </h2>

            @if (session('success'))
                <div x-data="{ show: true }" x-show="show" x-transition
                    class="flex items-center justify-between bg-green-500 text-white px-4 py-3 rounded-lg shadow-md mb-4">

                    <div class="flex items-center space-x-2">
                        <!-- Ikon sukses -->
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6 text-white" fill="none" viewBox="0 0 24 24"
                            stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                        </svg>
                        <span class="font-medium">{{ session('success') }}</span>
                    </div>

                    <!-- Tombol close -->
                    <button @click="show = false" class="ml-4 text-white hover:text-gray-200">
                        ✖
                    </button>
                </div>
            @endif


            @if ($errors->any())
                <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded mb-4">
                    <ul class="list-disc pl-5">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form action="{{ route('sa.pengaturan.ganti_sandi.update') }}" method="POST" class="space-y-6">
                @csrf
                @method('PUT')

                <div class="grid grid-cols-1 md:grid-cols-3 gap-6 items-center">
                    <!-- Kata Sandi Lama -->
                    <label for="old_password" class="text-gray-700 font-medium md:text-right">Kata Sandi Lama</label>
                    <div class="md:col-span-2">
                        <input type="password" id="old_password" name="old_password" required
                            class="border border-gray-300 px-4 py-2 rounded w-full focus:outline-none focus:ring-2 focus:ring-orange-400 @error('old_password') border-red-500 @enderror">
                        @error('old_password')
                            <span class="text-red-500 text-sm mt-1">{{ $message }}</span>
                        @enderror
                    </div>

                    <!-- Kata Sandi Baru -->
                    <label for="new_password" class="text-gray-700 font-medium md:text-right">Kata Sandi Baru</label>
                    <div class="md:col-span-2">
                        <input type="password" id="new_password" name="new_password" required
                            class="border border-gray-300 px-4 py-2 rounded w-full focus:outline-none focus:ring-2 focus:ring-orange-400 @error('new_password') border-red-500 @enderror">
                        @error('new_password')
                            <span class="text-red-500 text-sm mt-1">{{ $message }}</span>
                        @enderror
                    </div>

                    <!-- Konfirmasi Sandi Baru -->
                    <label for="new_password_confirmation" class="text-gray-700 font-medium md:text-right">Masukkan Kembali
                        Kata Sandi Baru</label>
                    <div class="md:col-span-2">
                        <input type="password" id="new_password_confirmation" name="new_password_confirmation" required
                            class="border border-gray-300 px-4 py-2 rounded w-full focus:outline-none focus:ring-2 focus:ring-orange-400 @error('new_password_confirmation') border-red-500 @enderror">
                        @error('new_password_confirmation')
                            <span class="text-red-500 text-sm mt-1">{{ $message }}</span>
                        @enderror
                    </div>
                </div>

                <!-- Tombol Simpan di tengah -->
                <div class="flex justify-center pt-8">
                    <button type="submit"
                        class="bg-orange-500 hover:bg-orange-600 text-white px-8 py-2 rounded-md font-semibold">
                        Simpan
                    </button>
                </div>

            </form>
        </div>
    </div>

    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
@endsection
