@extends('superadmin.layouts.app')

@section('content')
    <!-- Header -->
    @include('superadmin.layouts.header', ['title' => 'Data Perusahaan'])

    <div class="px-6 mt-6 pb-6 bg-gray-100 min-h-screen">

        <!-- Action Bar + Search -->
        <div class="flex justify-between items-center mb-4">
            <!-- Kiri: Tombol Aksi -->
            <div class="flex space-x-2">
                <!-- Tombol Tambah -->
                <a href="{{ route('sa.dtcompeny.perusahaan.create') }}"
                    class="bg-orange-500 text-white w-10 h-10 flex items-center justify-center rounded hover:bg-orange-600">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24"
                        stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
                    </svg>
                </a>

                <!-- Tombol Filter -->
                <button type="button" onclick="openDeleteModal()"
                    class="border-2 border-orange-500 text-orange-500 bg-white w-10 h-10 flex items-center justify-center rounded hover:bg-orange-50">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24"
                        stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M3 4a1 1 0 011-1h16a1 1 0 011 1v2a1 1 0 01-.293.707L14 13.414V19a1 1 0 01-.553.894l-4 2A1 1 0 018 21v-7.586L3.293 6.707A1 1 0 013 6V4z" />
                    </svg>
                </button> 



                <!-- Dropdown Kandidat -->
                <div class="relative">
                    <button onclick="toggleDropdown()"
                        class="bg-orange-500 text-white px-5 h-10 rounded flex items-center space-x-2 hover:bg-orange-600">
                        <span>Perusahaan</span>
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24"
                            stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                        </svg>
                    </button>

                    <!-- Isi Dropdown -->
                    <div id="dropdownMenu" class="hidden absolute mt-2 w-40 bg-white shadow rounded z-10">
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
                <form action="{{ route('sa.dtcompeny.perusahaan.index') }}" method="GET" class="flex gap-2">
                    <div class="relative">
                        <input type="text" name="search" placeholder="nama/username ..." value="{{ request('search') }}"
                            class="border rounded-lg pl-10 pr-3 py-2 text-sm w-64 focus:ring-2 focus:ring-orange-400 focus:border-orange-400 transition">
                        <svg xmlns="http://www.w3.org/2000/svg"
                            class="w-4 h-4 absolute left-3 top-3 text-gray-400 pointer-events-none" fill="none"
                            viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M21 21l-4.35-4.35M10 18a8 8 0 100-16 8 8 0 000 16z" />
                        </svg>
                    </div>
                    <button type="submit"
                        class="bg-orange-500 hover:bg-orange-600 transition text-white px-4 py-2 rounded-lg shadow">
                        Cari
                    </button>
                </form>
            </div>
        </div>

        <!-- Table -->
        <div class="bg-white border border-orange-500 overflow-x-auto shadow rounded-lg px-6 py-6">
            <table class="w-full text-sm text-center border-collapse">
                <thead class="bg-white text-black">
                    <tr>
                        <th class="px-6 py-3">ID</th>
                        <th class="px-6 py-3">Nama Perusahaan</th>
                        <th class="px-6 py-3">Email</th>
                        <th class="px-6 py-3">Telepon</th>
                        <th class="px-6 py-3">Alamat</th>
                        <th class="px-6 py-3">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($perusahaans as $perusahaan)
                    <tr class="border-b hover:bg-gray-50 transition">
                        <td class="px-6 py-3">{{ optional($perusahaan)->id ? str_pad($perusahaan->id, 6, '0', STR_PAD_LEFT) : '-' }}</td>
                        <td class="px-6 py-3">{{ optional($perusahaan)->namaPerusahaan ?? '-' }}</td>
                        <td class="px-6 py-3">{{ optional(optional($perusahaan)->user)->email ?? '-' }}</td>
                        <td class="px-6 py-3">{{ optional($perusahaan)->teleponPerusahaan ?: '-' }}</td>
                        <td class="px-6 py-3">
                            @if ($perusahaan && $perusahaan->alamats && $perusahaan->alamats->count() > 0) 
                                {{ $perusahaan->alamats->first()->kota ?: '-' }},
                                {{ $perusahaan->alamats->first()->provinsi ?: '-' }}
                            @else
                                -
                            @endif
                        </td>
                        <td class="px-6 py-3">
                            <div class="flex justify-center space-x-2">
                                <a href="{{ $perusahaan ? route('sa.dtcompeny.perusahaan.detail', $perusahaan->id) : '#' }}"
                                    class="bg-orange-500 hover:bg-orange-600 transition text-white px-4 py-1.5 rounded-xl shadow">
                                    View
                                </a>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="px-6 py-8 text-center text-gray-500">
                            Tidak ada data perusahaan
                        </td>
                    </tr>
                @endforelse
                </tbody>
            </table>
        </div>


        <!-- Pagination -->
        <div class="mt-4 flex justify-center">
            {{ $perusahaans->links() }}
        </div>
    </div>

    <script>
        function toggleDropdown() {
            document.getElementById('dropdownMenu').classList.toggle('hidden');
        }

        // Close dropdown when clicking outside
        document.addEventListener('click', function(event) {
            const dropdown = document.getElementById('dropdownMenu');
            const button = event.target.closest('button');

            if (!button || !button.onclick || !button.onclick.toString().includes('toggleDropdown')) {
                dropdown.classList.add('hidden');
            }
        });
    </script>

    {{-- NOTIFIKASI --}}
    @if (session('success'))
        <script>
            document.addEventListener("DOMContentLoaded", function() {
                Swal.fire({
                    icon: 'success',
                    title: 'Berhasil!',
                    text: '{{ session('success') }}',
                    timer: 3000,
                    showConfirmButton: false
                });
            });
        </script>
    @endif
@endsection
