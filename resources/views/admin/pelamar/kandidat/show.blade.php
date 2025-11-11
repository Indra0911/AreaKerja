@extends('admin.layouts.app')
@section('content')
    @include('admin.layouts.header', ['title' => 'Data Kandidat'])

    <div class="mt-6 shadow-md">
        <!-- Content -->
        <div class="max-w-7xl mx-auto bg-white shadow-lg rounded-lg p-8">

            <div class="flex justify-end mb-4">
                <a href="{{ route('admin.pelamar.kandidat.index') }}" class="text-gray-400 hover:text-gray-600 text-xl">
                    ✕
                </a>
            </div>
            <!-- HEADER -->
            <div class="flex justify-between items-center border-b pb-6">
                <!-- Foto + Info -->
                <div class="flex items-center gap-6">
                    <img src="{{ $kandidat->img_profile ? asset('storage/' . $kandidat->img_profile) : asset('img/default-user.png') }}"
                        alt="Profile" class="w-28 h-28 rounded-full object-cover">
                    <div>
                        <h1 class="text-2xl font-bold mb-1 text-orange-600">{{ $kandidat->nama_pelamar }}</h1>
                        <p class="text-gray-700 text-1xl">
                            @if ($kandidat->alamatPelamar->count() > 0)
                                @foreach ($kandidat->alamatPelamar as $alamat)
                                    <div class="rounded-lg mb-3">
                                        <p class="font-medium">{{ $alamat->label ?: 'Alamat Utama' }}</p>
                                        <p class="text-gray-700">{{ $alamat->detail }}</p>
                                        <p class="text-gray-600 text-sm mt-1">
                                            {{ $alamat->provinsi }}, {{ $alamat->kota }},
                                            {{ $alamat->kecamatan }}, {{ $alamat->desa }} {{ $alamat->kode_pos }}
                                        </p>
                                    </div>
                                @endforeach
                            @else
                                <p class="text-gray-500 italic">Belum ada alamat terdaftar</p>
                            @endif
                        </p>
                    </div>
                </div>

                <!-- Kontak -->
                <div class="flex flex-col gap-2 text-md">
                    <div class="flex items-center gap-2">
                        <i class="fa-solid fa-envelope text-orange-500"></i>
                        <span>{{ $kandidat->user->email }}</span>
                    </div>
                    <div class="flex items-center gap-2">
                        <i class="fa-solid fa-phone text-orange-500"></i>
                        <span>{{ $kandidat->teleponPelamar ?: '-' }}</span>
                    </div>
                    @if ($kandidat->socialMediaPelamar)
                        <div class="flex items-center ml-1 gap-2">
                            @if ($kandidat->socialMediaPelamar->instagram)
                                <a href="https://instagram.com/{{ $kandidat->socialMediaPelamar->instagram }}">
                                    <i class="fa-brands fa-instagram text-orange-500"></i>
                                    <span>{{ $kandidat->socialMediaPelamar->instagram }}</span>
                                </a>
                            @endif
                        </div>
                        <div class="flex ml-1 items-center gap-2">
                            @if ($kandidat->socialMediaPelamar->linkedin)
                                <a href="https://linkedin.com/in/{{ $kandidat->socialMediaPelamar->linkedin }}">
                                    <i class="fa-brands fa-linkedin text-orange-500"></i>
                                    <span>{{ $kandidat->socialMediaPelamar->linkedin }}</span>
                                </a>
                            @endif
                        </div>
                    @endif
                </div>
            </div>

            <!-- BODY (2 kolom) -->
            <div class="grid grid-cols-2 gap-8 mt-8 text-sm leading-relaxed">
                <!-- Kiri -->
                <div class="space-y-6">
                    <!-- Tentang Saya -->
                    <div>
                        <!-- Judul -->
                        <h2 class="text-orange-600 font-bold text-2xl mb-2">TENTANG SAYA</h2>

                        <hr class="border border-orange-500">

                        <!-- Isi teks -->
                        <p class="text-justify font-normal text-gray-800 leading-relaxed mt-3">
                            {{ $kandidat->deskripsi_diri ?: '-' }}
                        </p>
                    </div>

                    <!-- Skill -->
                    <div>
                        <h2 class="text-orange-600 font-bold text-2xl mb-2">KEAHLIAN & KOMPETENSI</h2>
                        <hr class="border border-orange-500">
                        @if ($kandidat->skill->count() > 0)
                            <ul class="space-y-1 mt-3">
                                @foreach ($kandidat->skill as $skill)
                                    <li class="flex justify-between border-b pb-1">
                                        <span> {{ $skill->skill }}</span>
                                        <span>{{ ucfirst($skill->experience_level) }}</span>
                                    </li>
                                @endforeach
                            </ul>
                        @else
                            <p class="text-gray-500 italic">Belum ada skills terdaftar</p>
                        @endif
                    </div>

                    <!-- Organisasi -->
                    <div>
                        <h2 class="text-orange-600 text-2xl font-bold mb-2">ORGANISASI</h2>
                        <hr class="border border-orange-500">
                        @if ($kandidat->pengalamanOrganisasi->count() > 0)
                            <div class="mb-3">
                                @foreach ($kandidat->pengalamanOrganisasi as $org)
                                    <ul class="space=y-1 mt-3">
                                        <li class="flex justify-between font-semibold">
                                            <span> {{ $org->nama_organisasi }} - {{ $org->jabatan }}</span>
                                            <span>({{ $org->tahun_awal }} - {{ $org->tahun_akhir ?: 'Sekarang' }})</span>
                                        </li>
                                    </ul>
                                    <h3 class="font-semibold">{{ $org->jabatan }}</h3>
                                    @if ($org->deskripsi)
                                        <p class="text-gray-500">
                                            {{ $org->deskripsi }}
                                        </p>
                                    @endif
                                @endforeach
                            </div>
                        @else
                            <p class="text-gray-500 italic">Belum ada pengalaman organisasi</p>
                        @endif
                    </div>
                </div>

                <!-- Kanan -->
                <div class="space-y-6">
                    <!-- Pengalaman Kerja -->
                    <div>
                        <h2 class="text-orange-600 text-2xl font-bold mb-2">PENGALAMAN KERJA</h2>
                        <hr class="border border-orange-500">
                        @if ($kandidat->pengalamanKerja->count() > 0)
                            <div class="mb-3">
                                @foreach ($kandidat->pengalamanKerja as $kerja)
                                    <ul class="space=y-1 mt-3">
                                        <li class="flex justify-between font-semibold">
                                            <span>{{ $kerja->jabatan_pekerjaan }}</span> <span>({{ $kerja->tahun_awal }} -
                                                {{ $kerja->tahun_akhir ?: 'Sekarang' }})</span>
                                        </li>
                                    </ul>
                                    <h3 class="font-semibold">{{ $kerja->nama_perusahaan }}</h3>
                                    @if ($kerja->deskripsi)
                                        <p class="text-gray-500">
                                            {{ $kerja->deskripsi }}
                                        </p>
                                    @endif
                                @endforeach
                            @else
                                <p class="text-gray-500 italic">Belum ada pengalaman kerja</p>
                        @endif
                    </div>

                    <!-- Pendidikan -->
                    <div>
                        <h2 class="text-orange-600 text-2xl font-bold mb-2">LATAR BELAKANG PENDIDIKAN</h2>
                        <hr class="border border-orange-500">
                        @if ($kandidat->riwayatPendidikan->count() > 0)
                            <div class="mb-3">
                                @foreach ($kandidat->riwayatPendidikan as $pendidikan)
                                    <ul class="space-y-1 mt-3">
                                        <li class="flex justify-between font-semibold">
                                            <span> {{ $pendidikan->pendidikan }} -
                                                {{ $pendidikan->asal_pendidikan }}</span>
                                            <span>({{ $pendidikan->tahun_awal }} -
                                                {{ $pendidikan->tahun_akhir ?: 'Sekarang' }})</span>
                                        </li>
                                        <h3 class="font-semibold">{{ $pendidikan->jurusan }}</h3>
                                    </ul>
                                @endforeach
                            </div>
                        @else
                            <p class="text-gray-500 italic">Belum ada riwayat pendidikan</p>
                        @endif
                    </div>
                </div>
            </div>
        </div>
        <!-- Footer -->
        <div class="text-center text-xs text-gray-500 mt-8 border-t pt-4">
            <div class="flex justify-center">
                <img src="{{ asset('img/logo_aker.png') }}" alt="Logo" class="w-20 h-20">
            </div>
            <p>Copyright© BambangKurnia.com</p>
        </div>
    </div>
@endsection
