@extends('superadmin.layouts.app')

@section('content')
    <!-- Header -->
    @include('superadmin.layouts.header', ['title' => 'Data Calon Kandidat'])

    <div class="px-6 pb-6 bg-gray-100 mt-6 min-h-screen">
        <!-- ====== Action Bar & Search ====== -->
        <div class="flex justify-between items-center mb-4">
            <!-- Kiri: Tombol Aksi -->
            <div class="flex space-x-2">
                <!-- Tambah Data -->
                <a href="{{ route('sa.cadat.create') }}"
                class="bg-orange-500 text-white w-10 h-10 flex items-center justify-center rounded hover:bg-orange-600">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none"
                        viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M12 4v16m8-8H4" />
                    </svg>
                </a>


                <!-- Filter -->
                <a href="#"
                   class="border-2 border-orange-500 text-orange-500 bg-white w-10 h-10 flex items-center justify-center rounded hover:bg-orange-50">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none"
                         viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                              d="M3 4a1 1 0 011-1h16a1 1 0 011 1v2a1 1 0 01-.293.707L14 13.414V19a1 1 0 01-.553.894l-4 2A1 1 0 018 21v-7.586L3.293 6.707A1 1 0 013 6V4z" />
                    </svg>
                </a>

                <!-- Dropdown Kandidat -->
                <div class="relative">
                    <button onclick="toggleDropdown()"
                            class="bg-orange-500 text-white px-5 h-10 rounded flex items-center space-x-2 hover:bg-orange-600">
                        <span>Calon Kandidat</span>
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none"
                             viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                  d="M19 9l-7 7-7-7" />
                        </svg>
                    </button>

                    <!-- Isi Dropdown -->
                    <div id="dropdownMenu" class="hidden absolute mt-2 w-40 bg-white shadow rounded z-10">
                        <a href="{{ route('sa.datapelamar.kandidat.index') }}"
                           class="block px-4 py-2 hover:bg-gray-100">Kandidat</a>
                        <a href="{{ route('sa.nonkandidat.index') }}"
                           class="block px-4 py-2 hover:bg-gray-100">Non Kandidat</a>
                        <a href="{{ route('sa.cadat.index') }}"
                           class="block px-4 py-2 hover:bg-gray-100">Calon Kandidat</a>
                    </div>
                </div>
            </div>

            <!-- Ganti bagian pencarian dengan ini -->
            <form action="{{ route('sa.cadat.index') }}" method="GET" class="flex gap-2">
                <div class="relative">
                    <input type="text" name="search" placeholder="Cari nama pelamar / user ..."
                        value="{{ request('search') }}"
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
                @if(request('search'))
                    <a href="{{ route('sa.cadat.index') }}" 
                        class="bg-gray-300 hover:bg-gray-400 transition text-gray-700 px-4 py-2 rounded-lg shadow">
                        Reset
                    </a>
                @endif
            </form>            
        </div>

        <!-- ====== Table Data ====== -->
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
                    @forelse($pelamars as $pelamar)
                        <tr class="border-b hover:bg-gray-50 transition">
                            <td class="px-4 py-3">{{ str_pad($pelamar->id, 1, '0', STR_PAD_LEFT) }}</td>
                            <td class="px-4 py-3">{{ $pelamar->nama_pelamar }}</td>
                
                            <!-- Pendidikan (hanya tingkat pendidikan tertinggi) -->
                            <td class="px-4 py-3">
                                @if($pelamar->riwayatPendidikan->count() > 0)
                                    @php
                                        $tingkatPendidikan = [
                                            'S3' => 7, 'S2' => 6, 'S1' => 5,
                                            'D4' => 4, 'D3' => 3, 'D2' => 2, 'D1' => 1,
                                            'SMK' => 0, 'SMA' => -1, 'MA' => -2,
                                            'SMP' => -3, 'MTS' => -4, 'SD' => -5, 'MI' => -6
                                        ];
                
                                        $pendidikanTertinggi = null;
                                        $maxTingkat = -999;
                
                                        foreach($pelamar->riwayatPendidikan as $pendidikan) {
                                            $tingkatStr = strtoupper($pendidikan->pendidikan);
                                            $tingkatKata = explode(' ', $tingkatStr)[0];
                
                                            if(array_key_exists($tingkatKata, $tingkatPendidikan) && 
                                               $tingkatPendidikan[$tingkatKata] > $maxTingkat) {
                                                $maxTingkat = $tingkatPendidikan[$tingkatKata];
                                                $pendidikanTertinggi = $tingkatKata;
                                            }
                                        }
                                    @endphp
                                    {{ $pendidikanTertinggi ?? $pelamar->riwayatPendidikan->first()->pendidikan }}
                                @else
                                    <span class="text-gray-400">-</span>
                                @endif
                            </td>
                
                            <!-- Skill (hanya 1 skill, ambil yang ahli atau pertama) -->
                            <td class="px-4 py-3">
                                @if($pelamar->skill->count() > 0)
                                    @php
                                        $skillAhli = $pelamar->skill->firstWhere('experience_level', 'Ahli');
                                        $skillTampil = $skillAhli ?? $pelamar->skill->first();
                                    @endphp
                                    <span class="bg-orange-100 text-orange-800 text-xs px-2 py-1 rounded">
                                        {{ $skillTampil->skill }}
                                        @if($skillTampil->experience_level)
                                            <span class="text-xs">({{ $skillTampil->experience_level }})</span>
                                        @endif
                                    </span>
                                @else
                                    <span class="text-gray-400">-</span>
                                @endif
                            </td>
                
                            <!-- Alamat (hanya kota & provinsi) -->
                            <td class="px-4 py-3">
                                @if($pelamar->alamatPelamar->count() > 0)
                                    @php
                                        $alamat = $pelamar->alamatPelamar->first();
                                    @endphp
                                    {{ $alamat->kota ?? '-' }},
                                    {{ $alamat->provinsi ?? '-' }}
                                @else
                                    <span class="text-gray-400">-</span>
                                @endif
                            </td>
                
                            <!-- Aksi -->
                            <td class="px-4 py-3 flex justify-center space-x-2">
                                <a href="{{ route('sa.cadat.show', $pelamar->id) }}"
                                    class="bg-orange-500 hover:bg-orange-600 transition text-white px-4 py-1.5 rounded-xl shadow">
                                    View
                                </a>
                                <form id="delete-form-{{ $pelamar->id }}" 
                                      action="{{ route('sa.cadat.destroy', $pelamar->id) }}" method="POST" class="hidden">
                                    @csrf
                                    @method('DELETE')
                                </form>
                                <button type="button" onclick="confirmDelete({{ $pelamar->id }})"
                                    class="bg-red-500 hover:bg-red-600 transition text-white px-4 py-1.5 rounded-xl shadow">
                                    Delete
                                </button>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="px-6 py-3 text-gray-500 text-center">
                                Belum ada calon kandidat.
                            </td>
                        </tr>
                    @endforelse
                </tbody>                
            </table>
        </div>
        
        <!-- Tambahkan Pagination -->
        <div class="mt-4 flex justify-center">
            {{ $pelamars->links() }}
        </div>
    </div>

    <!-- ====== Script ====== -->
    <script>
        function toggleDropdown() {
            document.getElementById('dropdownMenu').classList.toggle('hidden');
        }

        // Tutup dropdown jika klik di luar
        document.addEventListener('click', function (event) {
            const dropdown = document.getElementById('dropdownMenu');
            const button = event.target.closest('button');
            if (!button || !button.onclick || !button.onclick.toString().includes('toggleDropdown')) {
                dropdown.classList.add('hidden');
            }
        });
        
        // Konfirmasi delete dengan SweetAlert
        function confirmDelete(id) {
            Swal.fire({
                title: 'Apakah Anda yakin?',
                text: "Data calon kandidat ini akan dihapus permanen!",
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#3085d6',
                cancelButtonColor: '#d33',
                confirmButtonText: 'Ya, hapus!',
                cancelButtonText: 'Batal'
            }).then((result) => {
                if (result.isConfirmed) {
                    document.getElementById('delete-form-' + id).submit();
                }
            });
        }
    </script>

    <!-- SweetAlert Library -->
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    
    <!-- Notifikasi SweetAlert -->
    @if(session('success'))
        <script>
            document.addEventListener('DOMContentLoaded', function() {
                Swal.fire({
                    icon: 'success',
                    title: 'Berhasil!',
                    text: '{{ session('success') }}',
                    timer: 3000,
                    showConfirmButton: false,
                    toast: true,
                    position: 'top-end'
                });
            });
        </script>
    @endif

    @if(session('error'))
        <script>
            document.addEventListener('DOMContentLoaded', function() {
                Swal.fire({
                    icon: 'error',
                    title: 'Oops...',
                    text: '{{ session('error') }}',
                    confirmButtonText: 'OK'
                });
            });
        </script>
    @endif
@endsection