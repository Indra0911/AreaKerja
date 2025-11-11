@extends('superadmin.layouts.app')
@section('content')
    <!-- Header -->
    @include('superadmin.layouts.header', ['title' => 'Detail Kandidat'])

    <div class="container mx-auto p-6 mt-6" x-data="{ previewOpen: false, previewUrl: '' }">
        <div class="bg-white shadow rounded-lg p-6">
            <!-- Header Actions -->
            <div class="flex justify-between items-center mb-6">
                <h1 class="text-2xl font-bold">Detail Kandidat</h1>
                <div class="flex items-center gap-3">
                    <!-- Tombol Preview -->
                    <button 
                        @click="previewOpen = true; previewUrl = '{{ route('sa.datapelamar.kandidat.cetak', $kandidat->id) }}?preview=true'" 
                        class="flex items-center bg-blue-500 text-white px-4 py-2 rounded-lg hover:bg-blue-600 transition duration-200">
                        <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" 
                                  d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" 
                                  d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7
                                     -1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                        </svg>
                        Preview
                    </button>
                
                    <!-- Tombol Unduh CV -->
                    <a href="{{ route('sa.datapelamar.kandidat.cetak', $kandidat->id) }}" 
                       target="_blank"
                       class="flex items-center bg-blue-600 text-white px-4 py-2 rounded-lg hover:bg-blue-700 transition duration-200">
                        <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" 
                                  d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4" />
                        </svg>
                        Unduh CV
                    </a>
                
                    <!-- Tombol Kembali -->
                    <a href="{{ route('sa.datapelamar.kandidat.index') }}"
                       class="flex items-center bg-gray-500 text-white px-4 py-2 rounded-lg hover:bg-gray-600 transition duration-200">
                        <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" 
                                  d="M10 19l-7-7m0 0l7-7m-7 7h18" />
                        </svg>
                        Kembali
                    </a>
                </div>
                
            </div>

            <!-- Profile Section -->
            <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8">
                <!-- Foto Profile -->
                <div class="flex flex-col items-center">
                    <img src="{{ $kandidat->img_profile ? asset('storage/' . $kandidat->img_profile) : asset('img/default-user.png') }}"
                        class="w-32 h-32 rounded-full object-cover border-4 border-gray-200 mb-4"
                        alt="Foto Profil {{ $kandidat->nama_pelamar }}">
                    <h2 class="text-xl font-semibold">{{ $kandidat->nama_pelamar }}</h2>
                    <p class="text-gray-600">{{ $kandidat->gender }}</p>
                </div>

                <!-- Informasi Dasar -->
                <div class="md:col-span-2">
                    <h3 class="text-lg font-semibold mb-4 border-b pb-2">Informasi Dasar</h3>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <div>
                            <p class="text-sm text-gray-500">User ID</p>
                            <p class="font-medium">{{ $kandidat->user->id }}</p>
                        </div>
                        <div>
                            <p class="text-sm text-gray-500">Username</p>
                            <p class="font-medium">{{ $kandidat->user->username }}</p>
                        </div>
                        <div>
                            <p class="text-sm text-gray-500">Email</p>
                            <p class="font-medium">{{ $kandidat->user->email }}</p>
                        </div>
                        <div>
                            <p class="text-sm text-gray-500">No. Telepon</p>
                            <p class="font-medium">{{ $kandidat->teleponPelamar ?: '-' }}</p>
                        </div>
                        <div>
                            <p class="text-sm text-gray-500">Tanggal Lahir</p>
                            <p class="font-medium">
                                {{ $kandidat->tanggal_lahir ? \Carbon\Carbon::parse($kandidat->tanggal_lahir)->format('d M Y') : '-' }}
                            </p>
                        </div>
                        <div>
                            <p class="text-sm text-gray-500">Kategori</p>
                            <p class="font-medium">{{ $kandidat->kategori ?: '-' }}</p>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Deskripsi Diri -->
            <div class="mb-8">
                <h3 class="text-lg font-semibold mb-4 border-b pb-2">Deskripsi Diri</h3>
                <div class="border border-gray-200 rounded-lg p-3 bg-gray-50">
                    <p class="font-medium text-justify leading-relaxed text-gray-700">
                        {{ $kandidat->deskripsi_diri ?: '-' }}
                    </p>
                </div>
            </div>

            <!-- Alamat -->
            <div class="mb-8">
                <h3 class="text-lg font-semibold mb-4 border-b pb-2">Alamat</h3>
                @if ($kandidat->alamatPelamar->count() > 0)
                    <div class="space-y-3">
                        @foreach ($kandidat->alamatPelamar as $alamat)
                            <div class="bg-gray-100 p-4 rounded-lg">
                                <p class="font-medium">{{ $alamat->label ?: 'Alamat Utama' }}</p>
                                <p class="text-gray-700">{{ $alamat->detail }}</p>
                                <p class="text-gray-600 text-sm mt-1">
                                    {{ $alamat->provinsi }}, {{ $alamat->kota }},
                                    {{ $alamat->kecamatan }}, {{ $alamat->desa }} {{ $alamat->kode_pos }}
                                </p>
                            </div>
                        @endforeach
                    </div>
                @else
                    <p class="text-gray-500 italic">Belum ada alamat terdaftar</p>
                @endif
            </div>

            <!-- Pendidikan -->
            <div class="mb-8">
                <h3 class="text-lg font-semibold mb-4 border-b pb-2">Riwayat Pendidikan</h3>
                @if ($kandidat->riwayatPendidikan->count() > 0)
                    <div class="space-y-3">
                        @foreach ($kandidat->riwayatPendidikan as $pendidikan)
                            <div class="bg-gray-100 p-4 rounded-lg">
                                <p class="font-semibold">
                                    {{ $pendidikan->pendidikan }} - {{ $pendidikan->asal_pendidikan }}
                                    ({{ $pendidikan->tahun_awal }} - {{ $pendidikan->tahun_akhir ?: 'Sekarang' }})
                                </p>
                                <p class="text-gray-600 text-sm">
                                    {{ $pendidikan->jurusan }}
                                </p>
                                @if ($pendidikan->deskripsi)
                                    <p class="text-gray-600 mt-1">
                                        {{ $pendidikan->deskripsi }}
                                    </p>
                                @endif
                            </div>
                        @endforeach
                    </div>
                @else
                    <p class="text-gray-500 italic">Belum ada riwayat pendidikan</p>
                @endif
            </div>

            <!-- Pengalaman Organisasi -->
            <div class="mb-8">
                <h3 class="text-lg font-semibold mb-4 border-b pb-2">Pengalaman Organisasi</h3>
                @if ($kandidat->pengalamanOrganisasi->count() > 0)
                    <div class="space-y-3">
                        @foreach ($kandidat->pengalamanOrganisasi as $org)
                            <div class="bg-gray-100 p-4 rounded-lg">
                                <p class="font-semibold text-black">
                                    {{ $org->nama_organisasi }} - {{ $org->jabatan }}
                                    ({{ $org->tahun_awal }} - {{ $org->tahun_akhir ?: 'Sekarang' }})
                                </p>
                                @if ($org->deskripsi)
                                    <p class="text-gray-600 mt-1">
                                        {{ $org->deskripsi }}
                                    </p>
                                @endif
                            </div>
                        @endforeach
                    </div>
                @else
                    <p class="text-gray-500 italic">Belum ada pengalaman organisasi</p>
                @endif
            </div>

            <!-- Pengalaman Kerja -->
            <div class="mb-8">
                <h3 class="text-lg font-semibold mb-4 border-b pb-2">Pengalaman Kerja</h3>
                @if ($kandidat->pengalamanKerja->count() > 0)
                    <div class="space-y-3">
                        @foreach ($kandidat->pengalamanKerja as $kerja)
                            <div class="bg-gray-100 p-4 rounded-lg">
                                <p class="font-semibold text-black">
                                    {{ $kerja->jabatan_pekerjaan }} – {{ $kerja->nama_perusahaan }}
                                    ({{ $kerja->tahun_awal }} - {{ $kerja->tahun_akhir ?: 'Sekarang' }})
                                </p>
                                @if ($kerja->deskripsi)
                                    <p class="text-gray-600 mt-1">
                                        {{ $kerja->deskripsi }}
                                    </p>
                                @endif
                            </div>
                        @endforeach
                    </div>
                @else
                    <p class="text-gray-500 italic">Belum ada pengalaman kerja</p>
                @endif
            </div>

            <!-- Skills -->
            <div class="mb-8">
                <h3 class="text-lg font-semibold mb-4 border-b pb-2">Skills</h3>
                @if ($kandidat->skill->count() > 0)
                    <div class="flex flex-wrap gap-2">
                        @foreach ($kandidat->skill as $skill)
                            @php
                                $warna = match (strtolower($skill->experience_level)) {
                                    'pemula' => 'bg-yellow-400 text-white',
                                    'menengah' => 'bg-green-500 text-white',
                                    'ahli' => 'bg-blue-500 text-white',
                                    default => 'bg-gray-300 text-black',
                                };
                            @endphp
                            <span class="{{ $warna }} px-3 py-1 rounded-full text-sm">
                                {{ $skill->skill }}
                                @if ($skill->experience_level)
                                    <span class="text-xs">({{ ucfirst($skill->experience_level) }})</span>
                                @endif
                            </span>
                        @endforeach
                    </div>
                @else
                    <p class="text-gray-500 italic">Belum ada skills terdaftar</p>
                @endif
            </div>

            <!-- Media Sosial -->
            <div class="mb-8">
                <h3 class="text-lg font-semibold mb-4 border-b pb-2">Media Sosial</h3>
                @if ($kandidat->socialMediaPelamar)
                    <div class="grid grid-cols-2 md:grid-cols-4 gap-4">
                        @if ($kandidat->socialMediaPelamar->instagram)
                            <a href="https://instagram.com/{{ $kandidat->socialMediaPelamar->instagram }}" target="_blank"
                                class="flex items-center text-pink-600 hover:underline">
                                <svg class="w-5 h-5 mr-2" fill="currentColor" viewBox="0 0 24 24">
                                    <path d="M12 2.163c3.204 0 3.584.012 4.85.07 3.252.148 4.771 1.691 4.919 4.919.058 1.265.069 1.645.069 4.849 0 3.205-.012 3.584-.069 4.849-.149 3.225-1.664 4.771-4.919 4.919-1.266.058-1.644.07-4.85.07-3.204 0-3.584-.012-4.849-.07-3.26-.149-4.771-1.699-4.919-4.92-.058-1.265-.07-1.644-.07-4.849 0-3.204.013-3.583.07-4.849.149-3.227 1.664-4.771 4.919-4.919 1.266-.057 1.645-.069 4.849-.069zM5.838 12a6.162 6.162 0 1112.324 0 6.162 6.162 0 01-12.324 0zM12 16a4 4 0 110-8 4 4 0 010 8zm4.965-10.405a1.44 1.44 0 112.881.001 1.44 1.44 0 01-2.881-.001z" />
                                </svg>
                                Instagram
                            </a>
                        @endif

                        @if ($kandidat->socialMediaPelamar->linkedin)
                            <a href="https://linkedin.com/in/{{ $kandidat->socialMediaPelamar->linkedin }}" target="_blank"
                                class="flex items-center text-blue-700 hover:underline">
                                <svg class="w-5 h-5 mr-2" fill="currentColor" viewBox="0 0 24 24">
                                    <path d="M19 0h-14c-2.761 0-5 2.239-5 5v14c0 2.761 2.239 5 5 5h14c2.762 0 5-2.239 5-5v-14c0-2.761-2.238-5-5-5zm-11 19h-3v-11h3v11zm-1.5-12.268c-.966 0-1.75-.79-1.75-1.764s.784-1.764 1.75-1.764 1.75.79 1.75 1.764-.783 1.764-1.75 1.764zm13.5 12.268h-3v-5.604c0-3.368-4-3.113-4 0v5.604h-3v-11h3v1.765c1.396-2.586 7-2.777 7 2.476v6.759z" />
                                </svg>
                                LinkedIn
                            </a>
                        @endif

                        @if ($kandidat->socialMediaPelamar->website)
                            <a href="{{ $kandidat->socialMediaPelamar->website }}" target="_blank"
                                class="flex items-center text-gray-700 hover:underline">
                                <svg class="w-5 h-5 mr-2" fill="currentColor" viewBox="0 0 24 24">
                                    <path d="M12 2C6.48 2 2 6.48 2 12s4.48 10 10 10 10-4.48 10-10S17.52 2 12 2zm-1 17.93c-3.94-.49-7-3.85-7-7.93 0-.62.08-1.21.21-1.79L9 15v1c0 1.1.9 2 2 2v1.93zm6.9-2.54c-.26-.81-1-1.39-1.9-1.39h-1v-3c0-.55-.45-1-1-1H8v-2h2c.55 0 1-.45 1-1V7h2c1.1 0 2-.9 2-2v-.41c2.93 1.19 5 4.06 5 7.41 0 2.08-.8 3.97-2.1 5.39z" />
                                </svg>
                                Website
                            </a>
                        @endif

                        @if ($kandidat->socialMediaPelamar->twitter)
                            <a href="https://twitter.com/{{ $kandidat->socialMediaPelamar->twitter }}" target="_blank"
                                class="flex items-center text-blue-400 hover:underline">
                                <svg class="w-5 h-5 mr-2" fill="currentColor" viewBox="0 0 24 24">
                                    <path d="M23.953 4.57a10 10 0 01-2.825.775 4.958 4.958 0 002.163-2.723c-.951.555-2.005.959-3.127 1.184a4.92 4.92 0 00-8.384 4.482C7.69 8.095 4.067 6.13 1.64 3.162a4.822 4.822 0 00-.666 2.475c0 1.71.87 3.213 2.188 4.096a4.904 4.904 0 01-2.228-.616v.06a4.923 4.923 0 003.946 4.827 4.996 4.996 0 01-2.212.085 4.936 4.936 0 004.604 3.417 9.867 9.867 0 01-6.102 2.105c-.39 0-.779-.023-1.17-.067a13.995 13.995 0 007.557 2.209c9.053 0 13.998-7.496 13.998-13.985 0-.21 0-.42-.015-.63A9.935 9.935 0 0024 4.59z" />
                                </svg>
                                Twitter
                            </a>
                        @endif
                    </div>
                @else
                    <p class="text-gray-500 italic">Belum ada media sosial terdaftar</p>
                @endif
            </div>

            <!-- Action Buttons -->
            <div class="flex justify-end space-x-3 mt-8 pt-6 border-t">
                <!-- Edit Button -->
                <a href="{{ route('sa.datapelamar.kandidat.edit', $kandidat->id) }}"
                    class="bg-yellow-500 text-white px-4 py-2 rounded hover:bg-yellow-600 flex items-center">
                    <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path>
                    </svg>
                    Edit
                </a>

                <!-- Delete Button with Confirmation Modal -->
                <div x-data="{ confirmOpen: false }">
                    <button @click="confirmOpen = true"
                        class="bg-red-600 text-white px-4 py-2 rounded hover:bg-red-700 flex items-center">
                        <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path>
                        </svg>
                        Hapus
                    </button>

                    <!-- Confirmation Modal -->
                    <div x-show="confirmOpen" x-cloak 
                         class="fixed inset-0 flex items-center justify-center z-50"
                         style="display: none;">
                        <!-- Background Overlay -->
                        <div class="fixed inset-0 bg-black bg-opacity-40" @click="confirmOpen = false"></div>

                        <!-- Modal Content -->
                        <div class="bg-white rounded-2xl shadow-lg p-6 z-50 w-[400px] text-center">
                            <h2 class="text-lg font-semibold text-gray-800 mb-2">Konfirmasi</h2>
                            <p class="text-gray-600 mb-4">Apakah Anda yakin ingin menghapus kandidat ini?</p>

                            <div class="flex justify-center gap-3">
                                <button @click="confirmOpen = false"
                                    class="px-4 py-2 bg-gray-300 rounded-lg hover:bg-gray-400">
                                    Batal
                                </button>

                                <!-- Delete Form -->
                                <form id="deleteForm-{{ $kandidat->id }}"
                                    action="{{ route('sa.datapelamar.kandidat.destroy', $kandidat->id) }}" method="POST">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit"
                                        class="px-4 py-2 bg-red-600 text-white rounded-lg hover:bg-red-700">
                                        Hapus
                                    </button>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Back Button -->
                <a href="{{ route('sa.datapelamar.kandidat.index') }}"
                    class="bg-gray-500 text-white px-4 py-2 rounded hover:bg-gray-600 flex items-center">
                    <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path>
                    </svg>
                    Kembali
                </a>
            </div>
        </div>
    </div>

    <!-- Preview Modal -->
    <div x-show="previewOpen" 
         x-cloak
         class="fixed inset-0 bg-black bg-opacity-50 flex justify-center items-center z-50 p-4"
         @click.self="previewOpen = false">
        <div class="bg-white w-full max-w-6xl h-[90vh] rounded-xl shadow-lg flex flex-col overflow-hidden">
            <div class="flex justify-between items-center p-4 border-b">
                <h2 class="text-lg font-semibold text-gray-700">Preview CV</h2>
                <button @click="previewOpen = false" class="text-red-500 font-bold text-xl hover:text-red-700">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                    </svg>
                </button>
            </div>
            <div class="flex-1 overflow-auto">
                <iframe :src="previewUrl" class="w-full h-full border-0"></iframe>
            </div>
        </div>
    </div>

    <!-- Alpine.js -->
    <script src="//unpkg.com/alpinejs" defer></script>
    
    <!-- Style untuk x-cloak -->
    <style>
        [x-cloak] { display: none !important; }
    </style>
@endsection