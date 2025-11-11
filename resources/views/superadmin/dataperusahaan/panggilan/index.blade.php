@extends('superadmin.layouts.app')
@section('content')
    <!-- Header -->
    @include('superadmin.layouts.header', ['title' => 'Data Perusahaan'])

    <div class="p-6 bg-gray-100 min-h-screen">
        <!-- Action Bar + Search -->
        <div class="flex justify-between items-center mb-4">
            <!-- Kiri: Tombol Aksi -->
            <div class="flex space-x-2">
                <!-- Tombol Tambah -->
            

                <!-- Tombol Filter -->
                <a href="#"
                    class="border-2 border-orange-500 text-orange-500 bg-white w-10 h-10 flex items-center justify-center rounded hover:bg-orange-50">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24"
                        stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M3 4a1 1 0 011-1h16a1 1 0 011 1v2a1 1 0 01-.293.707L14 13.414V19a1 1 0 01-.553.894l-4 2A1 1 0 018 21v-7.586L3.293 6.707A1 1 0 013 6V4z" />
                    </svg>
                </a>

                <!-- Dropdown Talent Hunter -->
                <div class="relative" x-data="{ open: false }">
                    <button @click="open = !open"
                        class="bg-orange-500 text-white px-5 h-10 rounded flex items-center space-x-2 hover:bg-orange-600">
                        <span>Panggilan</span>
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24"
                            stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                        </svg>
                    </button>

                    <!-- Dropdown Menu -->
                    <div x-show="open" @click.away="open = false" x-transition
                        class="absolute mt-2 w-44 bg-white shadow-md rounded z-10"> 
                        <a href="{{ route('sa.dtcompeny.perusahaan.index') }}"
                            class="block px-4 py-2 hover:bg-gray-100">Perusahaan</a>
                        <a href="{{ route('sa.dtcompeny.recruit.index') }}"
                            class="block px-4 py-2 hover:bg-gray-100">Recruitment</a>
                        <a href="{{ route('sa.dtcompeny.talenthunter.index') }}"
                            class="block px-4 py-2 hover:bg-gray-100">Talent Hunter</a>
                        <a href="{{ route('sa.dtcompeny.perusahaan.panggilan.index') }}"
                            class="block px-4 py-2 hover:bg-gray-100">Panggilan</a>
                    </div>
                </div>
            </div>

            <!-- Kanan: Search -->
            <div class="flex gap-2">
                <div class="relative">
                    <input type="text" placeholder="nama/username ..."
                        class="border rounded-lg pl-10 pr-3 py-2 text-sm w-64 focus:ring-2 focus:ring-orange-400 focus:border-orange-400 transition">
                    <svg xmlns="http://www.w3.org/2000/svg"
                        class="w-4 h-4 absolute left-3 top-3 text-gray-400 pointer-events-none" fill="none"
                        viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M21 21l-4.35-4.35M10 18a8 8 0 100-16 8 8 0 000 16z" />
                    </svg>
                </div>
                <button class="bg-orange-500 hover:bg-orange-600 transition text-white px-4 py-2 rounded-lg shadow">
                    Cari
                </button>
            </div>
        </div>

        <!-- Tabel Data -->
        <div class="bg-white border border-orange-500 overflow-x-auto shadow rounded-lg px-6 py-6">
            <table class="w-full text-sm text-center border-collapse">
                <thead class="bg-white text-black">
                    <tr class="text-left">
                        <th class="px-4 py-3 border-b text-center">ID</th>
                        <th class="px-4 py-3 border-b text-center">Nama Perusahaan</th>
                        <th class="px-4 py-3 border-b text-center">Email</th>
                        <th class="px-4 py-3 border-b text-center">Telepon</th>
                        <th class="px-4 py-3 border-b text-center">Kepentingan</th>
                    </tr>
                </thead>
                <tbody class="text-gray-800">
                    @for ($i = 1; $i <= 10; $i++)
                        <tr class="hover:bg-gray-50">
                            <td class="px-4 py-3 border-b">0000000{{ $i }}</td>
                            <td class="px-4 py-3 border-b">Seven INC</td>
                            <td class="px-4 py-3 border-b">seveninc@gmail.com</td>
                            <td class="px-4 py-3 border-b">(0351)-123456</td>
                            <td class="px-4 py-3 border-b text-orange-500 cursor-pointer">List Nama Pekerja</td>
                        </tr>
                    @endfor
                </tbody>
            </table>
        </div>
    </div>

    <!-- Alpine.js -->
    <script src="//unpkg.com/alpinejs" defer></script>
@endsection
