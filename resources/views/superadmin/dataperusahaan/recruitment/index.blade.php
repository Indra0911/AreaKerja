@extends('superadmin.layouts.app')

@section('content')
    <!-- Header -->
    @include('superadmin.layouts.header', ['title' => 'Recruitment'])

    <div class="p-6 bg-gray-100 min-h-screen mt-6">
        <!-- Action Bar + Search -->
        <div class="flex justify-between items-center mb-4">
            <!-- Kiri: Tombol Aksi -->
            <div class="flex space-x-2">
                <!-- Tombol Filter -->
                <a href="#"
                    class="border-2 border-orange-500 text-orange-500 bg-white w-10 h-10 flex items-center justify-center rounded hover:bg-orange-50">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24"
                        stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M3 4a1 1 0 011-1h16a1 1 0 011 1v2a1 1 0 01-.293.707L14 13.414V19a1 1 0 01-.553.894l-4 2A1 1 0 018 21v-7.586L3.293 6.707A1 1 0 013 6V4z" />
                    </svg>
                </a>

                <!-- Dropdown Menu -->
                <div class="relative">
                    <button onclick="toggleDropdown()"
                        class="bg-orange-500 text-white px-5 h-10 rounded flex items-center space-x-2 hover:bg-orange-600">
                        <span>Recruitment</span>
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

            <!-- Kanan: Search & Filter -->
            <div class="flex gap-2">
                <!-- Filter Kota -->
                <select id="kotaFilter" class="border rounded-lg px-3 py-2 text-sm focus:ring-2 focus:ring-orange-400 focus:border-orange-400 transition">
                    <option value="">Semua Kota</option>
                    @foreach($kotaList as $kota)
                        <option value="{{ $kota }}">{{ $kota }}</option>
                    @endforeach
                </select>
                
                <!-- Search -->
                <form action="{{ route('sa.dtcompeny.recruit.index') }}" method="GET" class="flex gap-2">
                    <div class="relative">
                        <input type="text" name="search" placeholder="nama/username ..."
                            value="{{ request('search') }}"
                            class="border rounded-lg pl-10 pr-3 py-2 text-sm w-64 focus:ring-2 focus:ring-orange-400 focus:border-orange-400 transition">
                        <svg xmlns="http://www.w3.org/2000/svg"
                            class="w-4 h-4 absolute left-3 top-3 text-gray-400 pointer-events-none" fill="none"
                            viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M21 21l-4.35-4.35M10 18a8 8 0 100-16 8 8 0 000 16z" />
                        </svg>
                    </div>
                    <button type="submit" class="bg-orange-500 hover:bg-orange-600 transition text-white px-4 py-2 rounded-lg shadow">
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
                        <th class="px-4 py-3">ID</th>
                        <th class="px-4 py-3">Nama</th>
                        <th class="px-4 py-3">Pendidikan</th>
                        <th class="px-4 py-3">Skill</th>
                        <th class="px-4 py-3">Alamat</th>
                        <th class="px-4 py-3">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($recruits as $recruit)
                        <tr class="border-b hover:bg-gray-50 transition">
                            <td class="px-4 py-3">{{ str_pad($recruit->id, 6, '0', STR_PAD_LEFT) }}</td>
                            <td class="px-4 py-3">{{ $recruit->nama_pelamar }}</td>
                            <td class="px-4 py-3">
                                @if($recruit->riwayatPendidikan->isNotEmpty())
                                    {{ $recruit->riwayatPendidikan->last()->pendidikan }}
                                @else
                                    -
                                @endif
                            </td>
                            <td class="px-4 py-3">
                                @if($recruit->skill->isNotEmpty())
                                    {{ $recruit->skill->first()->skill }}
                                @else
                                    -
                                @endif
                            </td>
                            <td class="px-4 py-3">
                                @if($recruit->alamatPelamar)
                                    {{ $recruit->alamatPelamar->kota }}
                                @else
                                    -
                                @endif
                            </td>
                            <td class="px-4 py-3">
                                <div class="flex justify-center space-x-2">
                                    <!-- Detail -->
                                    <a href="{{ route('sa.dtcompeny.recruit.show', $recruit->id) }}"
                                        class="bg-blue-500 hover:bg-blue-600 transition text-white px-3 py-1 rounded-lg shadow">
                                        Detail
                                    </a>
                                    
                                    <!-- Edit -->
                                    <a href="{{ route('sa.dtcompeny.recruit.edit', $recruit->id) }}"
                                        class="bg-green-500 hover:bg-green-600 transition text-white px-3 py-1 rounded-lg shadow">
                                        Edit
                                    </a>
                                    
                                    <!-- Hapus -->
                                    <form action="{{ route('sa.dtcompeny.recruit.destroy', $recruit->id) }}" method="POST" onsubmit="return confirm('Apakah Anda yakin ingin menghapus data ini?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="bg-red-500 hover:bg-red-600 transition text-white px-3 py-1 rounded-lg shadow">
                                            Hapus
                                        </button>
                                    </form>
                                    
                                    <!-- Cetak CV -->
                                    <a href="{{ route('sa.dtcompeny.recruit.cetakCV', $recruit->id) }}" target="_blank"
                                        class="bg-purple-500 hover:bg-purple-600 transition text-white px-3 py-1 rounded-lg shadow">
                                        CV
                                    </a>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="px-4 py-8 text-center text-gray-500">
                                Tidak ada data recruitment
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
            
            <!-- Pagination -->
            <div class="mt-4 flex justify-center">
                {{ $recruits->links() }}
            </div>
        </div>
    </div>

    <script>
        function toggleDropdown() {
            document.getElementById('dropdownMenu').classList.toggle('hidden');
        }
        
        // Filter kota
        document.getElementById('kotaFilter').addEventListener('change', function() {
            const kota = this.value;
            const url = new URL(window.location.href);
            url.searchParams.set('kota', kota);
            window.location.href = url.toString();
        });
        
        // Set selected kota
        document.addEventListener('DOMContentLoaded', function() {
            const urlParams = new URLSearchParams(window.location.search);
            const selectedKota = urlParams.get('kota');
            if (selectedKota) {
                document.getElementById('kotaFilter').value = selectedKota;
            }
        });
    </script>
@endsection