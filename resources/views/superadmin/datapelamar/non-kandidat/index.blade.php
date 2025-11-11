@extends('superadmin.layouts.app')
@section('content')
    <!-- Header -->
    @include('superadmin.layouts.header', ['title' => 'Non Kandidat'])


    <div class="px-6 mt-6 pb-6 bg-gray-100 min-h-screen">

        <!-- Action Bar + Search -->
        <div class="flex justify-between items-center mb-4">
            <!-- Kiri: Tombol Aksi -->
            <div class="flex space-x-2">
                <!-- Tombol Tambah -->
                <a href="{{ route('sa.nonkandidat.create') }}"
                    class="bg-orange-500 text-white w-10 h-10 flex items-center justify-center rounded hover:bg-orange-600">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24"
                        stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
                    </svg>
                </a>

                <!-- Tombol Filter -->
                <a href="#"
                    class="border border-orange-500 text-orange-500 bg-white w-10 h-10 flex items-center justify-center rounded hover:bg-orange-50">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24"
                        stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M3 4a1 1 0 011-1h16a1 1 0 011 1v2a1 1 0 01-.293.707L14 13.414V19a1 1 0 01-.553.894l-4 2A1 1 0 018 21v-7.586L3.293 6.707A1 1 0 013 6V4z" />
                    </svg>
                </a>

                <!-- Dropdown Kandidat -->
                <div class="relative">
                    <button onclick="toggleDropdown()"
                        class="bg-orange-500 text-white px-5 h-10 rounded flex items-center space-x-2 hover:bg-orange-600">
                        <span class="text-sm font-medium"> Non Kandidat</span>
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24"
                            stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                        </svg>
                    </button>

                    <div id="dropdownMenu" class="hidden absolute mt-2 w-40 bg-white shadow rounded z-10">
                        <div class="px-4 py-2 text-xs text-gray-400">Pilih kategori</div>
                        <hr>
                        <a href="{{ route('sa.datapelamar.kandidat.index') }}"
                            class="block px-4 py-2 hover:bg-gray-100 text-sm">Kandidat</a>
                        <a href="{{ route('sa.nonkandidat.index') }}" class="block px-4 py-2 hover:bg-gray-100 text-sm">Non
                            Kandidat</a>
                        <a href="{{ route('sa.cadat.index') }}" class="block px-4 py-2 hover:bg-gray-100 text-sm">Calon
                            Kandidat</a>
                    </div>
                </div>


                <!-- 🔥 Dropdown Kota -->
                <div class="relative">
                    <button onclick="toggleCityDropdown()"
                        class="bg-orange-500 border border-gray-300 text-white px-5 h-10 rounded flex items-center space-x-2 hover:bg-orange-600">
                        <span class="text-sm font-medium">
                            {{ request('kota') ? ucfirst(request('kota')) : 'Filter Kota' }}
                        </span>
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24"
                            stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                        </svg>
                    </button>

                    <!-- Isi Dropdown Kota -->
                    <div id="cityDropdown" class="hidden absolute mt-2 w-40 bg-white shadow rounded z-10">
                        <!-- 🔹 Opsi All City -->
                        <a href="{{ route('sa.datapelamar.kandidat.index') }}"
                            class="block px-4 py-2 hover:bg-gray-100 text-sm font-semibold text-orange-600">
                            All City
                        </a>
                        <hr>

                        @forelse($kotaList as $kota)
                            <a href="{{ request()->fullUrlWithQuery(['kota' => strtolower($kota)]) }}"
                                class="block px-4 py-2 hover:bg-gray-100 text-sm">
                                {{ $kota }}
                            </a>
                        @empty
                            <div class="px-4 py-2 text-sm text-gray-500">Belum ada data kota</div>
                        @endforelse
                    </div>
                </div>


            </div>

            <!-- Kanan: Search -->
            <form action="{{ route('sa.nonkandidat.index') }}" method="GET" class="flex gap-2">
                <div class="relative">
                    <input type="text" name="q" value="{{ request('q') }}" placeholder="Nama kandidat ..."
                        class="border rounded-lg pl-10 pr-3 py-2 text-sm w-64 focus:ring-2 focus:ring-orange-400 focus:border-orange-400 transition">
                    <svg xmlns="http://www.w3.org/2000/svg"
                        class="w-4 h-4 absolute left-3 top-3 text-gray-400 pointer-events-none" fill="none"
                        viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M21 21l-4.35-4.35M10 18a8 8 0 100-16 8 8 0 000 16z" />
                    </svg>
                </div>
                <button type="submit"
                    class="bg-orange-500 hover:bg-orange-600 transition text-white px-4 py-2 rounded-lg shadow text-sm">
                    Cari
                </button>
            </form>

        </div>

        <!-- 🔥 Tabel Kandidat -->
        <div class="bg-white border border-orange-500 overflow-x-auto shadow rounded-lg px-6 py-6">
            <table class="w-full text-sm text-center border-collapse">
                <thead class="bg-white text-black">
                    <tr>
                        <th class="px-6 py-3">ID</th>
                        <th class="px-6 py-3 ">Nama</th>
                        <th class="px-6 py-3 ">Pendidikan</th>
                        <th class="px-6 py-3 ">Skill</th>
                        <th class="px-6 py-3 ">Alamat</th>
                        <th class="px-6 py-3 ">Detail</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($kandidats as $index => $kandidat)
                        <tr class="{{ $index === 0 ? '' : 'border-t' }} hover:bg-gray-50">
                            <td class="px-6 py-3">{{ $kandidat->user->id ?? '-' }}</td>
                            <td class="px-6 py-3">{{ $kandidat->nama_pelamar ?? '-' }}</td>
                            <td class="px-6 py-3">
                                @if ($kandidat->riwayatPendidikan->count() > 0)
                                    {{ $kandidat->riwayatPendidikan->last()->pendidikan ?? '-' }}
                                @else
                                    -
                                @endif
                            </td>
                            <td class="px-6 py-3">
                                @if ($kandidat->skill && $kandidat->skill->count() > 0)
                                    @php
                                        // urutkan skill berdasarkan prioritas level
                                        $prioritas = ['pemula' => 1, 'menengah' => 2, 'ahli' => 3];

                                        $skill = $kandidat->skill
                                            ->sortByDesc(function ($s) use ($prioritas) {
                                                return $prioritas[strtolower($s->experience_level ?? '')] ?? 0;
                                            })
                                            ->sortByDesc('created_at') // kalau level sama, ambil yang terbaru
                                            ->first();
                                    @endphp

                                    {{ $skill->skill }}
                                @else
                                    -
                                @endif
                            </td>
                            <td class="px-6 py-3">
                                @if ($kandidat->alamatPelamar->count() > 0)
                                    {{ $kandidat->alamatPelamar->first()->provinsi ?? '-' }}
                                @else
                                    -
                                @endif
                            </td>
                            <td class="px-6 py-3">
                                <a href="{{ route('sa.nonkandidat.show', $kandidat->id) }}"
                                    class="bg-orange-500 text-white px-4 py-1 rounded hover:bg-orange-600">
                                    View
                                </a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="px-6 py-3 text-gray-500">
                                Belum ada non kandidat.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <!-- 🔥 Script Dropdown -->
    <script>
        function toggleDropdown() {
            document.getElementById('dropdownMenu').classList.toggle('hidden');
        }

        function toggleCityDropdown() {
            document.getElementById('cityDropdown').classList.toggle('hidden');
        }
    </script>

    <script>
        // Toggle Dropdown Kandidat
        function toggleDropdown() {
            document.getElementById("dropdownMenu").classList.toggle("hidden");
            document.getElementById("cityDropdown").classList.add("hidden"); // tutup kota kalau buka kandidat
        }

        // Toggle Dropdown Kota
        function toggleCityDropdown() {
            document.getElementById("cityDropdown").classList.toggle("hidden");
            document.getElementById("dropdownMenu").classList.add("hidden"); // tutup kandidat kalau buka kota
        }

        // Tutup dropdown kalau klik di luar
        window.addEventListener("click", function(e) {
            const kandidatBtn = document.querySelector("button[onclick='toggleDropdown()']");
            const kandidatDropdown = document.getElementById("dropdownMenu");

            const kotaBtn = document.querySelector("button[onclick='toggleCityDropdown()']");
            const kotaDropdown = document.getElementById("cityDropdown");

            if (!kandidatBtn.contains(e.target) && !kandidatDropdown.contains(e.target)) {
                kandidatDropdown.classList.add("hidden");
            }

            if (!kotaBtn.contains(e.target) && !kotaDropdown.contains(e.target)) {
                kotaDropdown.classList.add("hidden");
            }
        });
    </script>


    @push('scripts')
        <!-- SweetAlert Library -->
        <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

        <!-- CSS untuk Animasi -->
        <style>
            @keyframes bounceIn {
                0% {
                    opacity: 0;
                    transform: scale(.3);
                }

                50% {
                    transform: scale(1.05);
                }

                70% {
                    transform: scale(.9);
                }

                100% {
                    opacity: 1;
                    transform: scale(1);
                }
            }

            @keyframes fadeInDown {
                0% {
                    opacity: 0;
                    transform: translateY(-20px);
                }

                100% {
                    opacity: 1;
                    transform: translateY(0);
                }
            }

            .animated {
                animation-duration: 1s;
                animation-fill-mode: both;
            }

            .bounceIn {
                animation-name: bounceIn;
            }

            .fadeInDown {
                animation-name: fadeInDown;
            }
        </style>

        <!-- Notifikasi SweetAlert -->
        <script>
            document.addEventListener('DOMContentLoaded', function() {
                // Notifikasi sukses dengan animasi
                @if (session('success'))
                    const Toast = Swal.mixin({
                        toast: true,
                        position: 'top-end',
                        showConfirmButton: false,
                        timer: 3000,
                        timerProgressBar: true,
                        didOpen: (toast) => {
                            toast.addEventListener('mouseenter', Swal.stopTimer)
                            toast.addEventListener('mouseleave', Swal.resumeTimer)
                        }
                    });

                    Toast.fire({
                        icon: 'success',
                        title: '{{ session('success') }}'
                    });
                @endif

                // Notifikasi error dengan animasi
                @if (session('error'))
                    Swal.fire({
                        icon: 'error',
                        title: 'Oops...',
                        text: '{{ session('error') }}',
                        footer: 'Silakan coba lagi atau hubungi administrator'
                    });
                @endif

                // Notifikasi status lulus dengan animasi khusus
                @if (session('status_lulus'))
                    Swal.fire({
                        title: 'Selamat!',
                        text: '{{ session('status_lulus') }}',
                        icon: 'success',
                        showCancelButton: false,
                        confirmButtonText: 'Lihat Kandidat',
                        confirmButtonColor: '#3085d6',
                        animation: true,
                        customClass: {
                            popup: 'animated bounceIn'
                        }
                    }).then((result) => {
                        if (result.isConfirmed) {
                            window.location.href = "{{ route('sa.datapelamar.kandidat.index') }}";
                        }
                    });
                @endif

                // Notifikasi status gugur dengan animasi khusus
                @if (session('status_gugur'))
                    Swal.fire({
                        title: 'Informasi',
                        text: '{{ session('status_gugur') }}',
                        icon: 'info',
                        showCancelButton: false,
                        confirmButtonText: 'Lihat Non Kandidat',
                        confirmButtonColor: '#3085d6',
                        animation: true,
                        customClass: {
                            popup: 'animated fadeInDown'
                        }
                    }).then((result) => {
                        if (result.isConfirmed) {
                            window.location.href = "{{ route('sa.nonkandidat.index') }}";
                        }
                    });
                @endif
            });
        </script>
    @endpush
@endsection
