@extends('superadmin.layouts.app')
@section('content')
    <!-- Header -->
    @include('superadmin.layouts.header', ['title' => 'Edit Non Kandidat'])

    <div class="container mx-auto p-6 bg-white shadow rounded-lg mt-6">

        {{-- Tampilkan semua error validasi --}}
        @if ($errors->any())
            <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded mb-4">
                <strong>Perbaiki kesalahan berikut:</strong>
                <ul>
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route('sa.nonkandidat.update', $kandidat->id) }}" method="POST" enctype="multipart/form-data">
            @csrf
            @method('PUT')

            {{-- Foto Profil --}}
            <div class="flex flex-col items-center mb-6">
                <img src="{{ $kandidat->img_profile ? asset('storage/' . $kandidat->img_profile) : asset('img/default-user.png') }}"
                    id="preview-image" class="w-32 h-32 rounded-full object-cover border-4 border-gray-200 mb-4">
                <div>
                    <label class="bg-blue-600 text-white px-4 py-2 rounded cursor-pointer hover:bg-blue-700">
                        Ganti Foto
                        <input type="file" name="img_profile" class="hidden" id="image-upload">
                    </label>
                </div>
            </div>

            {{-- Data User --}}
            <div class="bg-gray-50 p-4 rounded-lg mb-6">
                <h2 class="text-lg font-semibold mb-4">Data Akun</h2>
                <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                    <div>
                        <label class="block mb-1">Username <span class="text-red-500">*</span></label>
                        <input type="text" name="username" value="{{ old('username', $kandidat->user->username) }}"
                            class="w-full border rounded p-2 @error('username') border-red-500 @enderror" required>
                        @error('username')
                            <span class="text-red-500 text-sm">{{ $message }}</span>
                        @enderror
                    </div>
                    <div>
                        <label class="block mb-1">Email <span class="text-red-500">*</span></label>
                        <input type="email" name="email" value="{{ old('email', $kandidat->user->email) }}"
                            class="w-full border rounded p-2 @error('email') border-red-500 @enderror" required>
                        @error('email')
                            <span class="text-red-500 text-sm">{{ $message }}</span>
                        @enderror
                    </div>
                    <div>
                        <label class="block mb-1">Password <span class="text-gray-500">(Kosongkan jika tidak
                                diubah)</span></label>
                        <input type="password" name="password"
                            class="w-full border rounded p-2 @error('password') border-red-500 @enderror"
                            placeholder="Biarkan kosong jika tidak ingin mengubah">
                        @error('password')
                            <span class="text-red-500 text-sm">{{ $message }}</span>
                        @enderror
                    </div>
                </div>
            </div>

            {{-- Data Pelamar --}}
            <div class="bg-gray-50 p-4 rounded-lg mb-6">
                <h2 class="text-lg font-semibold mb-4">Data Pribadi</h2>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div>
                        <label class="block mb-1">Nama Lengkap <span class="text-red-500">*</span></label>
                        <input type="text" name="nama_pelamar" value="{{ old('nama_pelamar', $kandidat->nama_pelamar) }}"
                            class="w-full border rounded p-2 @error('nama_pelamar') border-red-500 @enderror" required>
                        @error('nama_pelamar')
                            <span class="text-red-500 text-sm">{{ $message }}</span>
                        @enderror
                    </div>
                    <div>
                        <label class="block mb-1">No. Telepon</label>
                        <input type="text" name="teleponPelamar"
                            value="{{ old('teleponPelamar', $kandidat->teleponPelamar) }}"
                            class="w-full border rounded p-2">
                    </div>
                    <div>
                        <label class="block mb-1">Tanggal Lahir</label>
                        <input type="date" name="tanggal_lahir"
                            value="{{ old('tanggal_lahir', $kandidat->tanggal_lahir) }}" class="w-full border rounded p-2">
                    </div>
                    <div>
                        <label class="block mb-1">Gender <span class="text-red-500">*</span></label>
                        <div class="flex space-x-4 mt-1">
                            <label class="inline-flex items-center">
                                <input type="radio" name="gender" value="laki-laki"
                                    {{ old('gender', $kandidat->gender) == 'laki-laki' ? 'checked' : '' }}
                                    class="form-radio">
                                <span class="ml-2">Laki-Laki</span>
                            </label>
                            <label class="inline-flex items-center">
                                <input type="radio" name="gender" value="perempuan"
                                    {{ old('gender', $kandidat->gender) == 'perempuan' ? 'checked' : '' }}
                                    class="form-radio">
                                <span class="ml-2">Perempuan</span>
                            </label>
                        </div>
                        @error('gender')
                            <span class="text-red-500 text-sm">{{ $message }}</span>
                        @enderror
                    </div>
                    <!-- Tambahkan field deskripsi_diri di sini -->
                    <div class="md:col-span-2">
                        <label class="block mb-1">Deskripsi Diri</label>
                        <textarea name="deskripsi_diri" rows="3" class="w-full border rounded p-2"
                            placeholder="Ceritakan tentang diri Anda...">{{ old('deskripsi_diri', $kandidat->deskripsi_diri) }}</textarea>
                        @error('deskripsi_diri')
                            <span class="text-red-500 text-sm">{{ $message }}</span>
                        @enderror
                    </div>
                </div>
            </div>

            {{-- Alamat --}}
            <div class="bg-gray-50 p-4 rounded-lg mb-6">
                <h2 class="text-lg font-semibold mb-4">Alamat</h2>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div>
                        <label class="block mb-1">Label Alamat</label>
                        <input type="text" name="alamat[label]"
                            value="{{ old('alamat.label', optional($kandidat->alamatPelamar->first())->label) }}"
                            class="w-full border rounded p-2" placeholder="Contoh: Alamat Rumah">
                    </div>
                    <div>
                        <label class="block mb-1">Provinsi</label>
                        <input type="text" name="alamat[provinsi]"
                            value="{{ old('alamat.provinsi', optional($kandidat->alamatPelamar->first())->provinsi) }}"
                            class="w-full border rounded p-2">
                    </div>
                    <div>
                        <label class="block mb-1">Kota/Kabupaten</label>
                        <input type="text" name="alamat[kota]"
                            value="{{ old('alamat.kota', optional($kandidat->alamatPelamar->first())->kota) }}"
                            class="w-full border rounded p-2">
                    </div>
                    <div>
                        <label class="block mb-1">Kecamatan</label>
                        <input type="text" name="alamat[kecamatan]"
                            value="{{ old('alamat.kecamatan', optional($kandidat->alamatPelamar->first())->kecamatan) }}"
                            class="w-full border rounded p-2">
                    </div>
                    <div>
                        <label class="block mb-1">Desa/Kelurahan</label>
                        <input type="text" name="alamat[desa]"
                            value="{{ old('alamat.desa', optional($kandidat->alamatPelamar->first())->desa) }}"
                            class="w-full border rounded p-2">
                    </div>
                    <div>
                        <label class="block mb-1">Kode Pos</label>
                        <input type="text" name="alamat[kode_pos]"
                            value="{{ old('alamat.kode_pos', optional($kandidat->alamatPelamar->first())->kode_pos) }}"
                            class="w-full border rounded p-2">
                    </div>
                    <div class="md:col-span-2">
                        <label class="block mb-1">Detail Alamat</label>
                        <textarea name="alamat[detail]" rows="2" class="w-full border rounded p-2">{{ old('alamat.detail', optional($kandidat->alamatPelamar->first())->detail) }}</textarea>
                    </div>
                </div>
            </div>

            {{-- Pendidikan --}}
            <div class="bg-gray-50 p-4 rounded-lg mb-6">
                <div class="flex justify-between items-center mb-4">
                    <h2 class="text-lg font-semibold">Riwayat Pendidikan</h2>
                    <button type="button" id="add-pendidikan"
                        class="bg-green-600 text-white px-3 py-1 rounded hover:bg-green-700">
                        + Tambah
                    </button>
                </div>
                <div id="pendidikan-container">
                    @forelse($kandidat->riwayatPendidikan as $index => $pendidikan)
                        <div class="pendidikan-item grid grid-cols-1 md:grid-cols-4 gap-4 mb-4 p-3 bg-white rounded">
                            <div>
                                <label class="block mb-1 text-sm">Pendidikan</label>
                                <input type="text" name="pendidikan[{{ $index }}][pendidikan]"
                                    value="{{ old("pendidikan.$index.pendidikan", $pendidikan->pendidikan) }}"
                                    class="w-full border rounded p-2" placeholder="Contoh: S1">
                            </div>
                            <div>
                                <label class="block mb-1 text-sm">Jurusan</label>
                                <input type="text" name="pendidikan[{{ $index }}][jurusan]"
                                    value="{{ old("pendidikan.$index.jurusan", $pendidikan->jurusan) }}"
                                    class="w-full border rounded p-2" placeholder="Contoh: Teknik Informatika">
                            </div>
                            <div>
                                <label class="block mb-1 text-sm">Asal</label>
                                <input type="text" name="pendidikan[{{ $index }}][asal_pendidikan]"
                                    value="{{ old("pendidikan.$index.asal_pendidikan", $pendidikan->asal_pendidikan) }}"
                                    class="w-full border rounded p-2" placeholder="Contoh: Universitas Indonesia">
                            </div>
                            <div class="flex space-x-2">
                                <div class="flex-1">
                                    <label class="block mb-1 text-sm">Tahun</label>
                                    <input type="text" name="pendidikan[{{ $index }}][tahun_awal]"
                                        value="{{ old("pendidikan.$index.tahun_awal", $pendidikan->tahun_awal) }}"
                                        class="w-full border rounded p-2" placeholder="2018">
                                </div>
                                <div class="flex-1">
                                    <label class="block mb-1 text-sm">Sampai</label>
                                    <input type="text" name="pendidikan[{{ $index }}][tahun_akhir]"
                                        value="{{ old("pendidikan.$index.tahun_akhir", $pendidikan->tahun_akhir) }}"
                                        class="w-full border rounded p-2" placeholder="2022">
                                </div>
                            </div>
                            <div class="md:col-span-4 text-right">
                                <button type="button" class="text-red-500 hover:text-red-700 remove-pendidikan">
                                    <i data-feather="trash-2" class="w-4 h-4"></i>
                                </button>
                            </div>
                        </div>
                    @empty
                        <div class="pendidikan-item grid grid-cols-1 md:grid-cols-4 gap-4 mb-4 p-3 bg-white rounded">
                            <div>
                                <label class="block mb-1 text-sm">Pendidikan</label>
                                <input type="text" name="pendidikan[0][pendidikan]" class="w-full border rounded p-2"
                                    placeholder="Contoh: S1">
                            </div>
                            <div>
                                <label class="block mb-1 text-sm">Jurusan</label>
                                <input type="text" name="pendidikan[0][jurusan]" class="w-full border rounded p-2"
                                    placeholder="Contoh: Teknik Informatika">
                            </div>
                            <div>
                                <label class="block mb-1 text-sm">Asal</label>
                                <input type="text" name="pendidikan[0][asal_pendidikan]"
                                    class="w-full border rounded p-2" placeholder="Contoh: Universitas Indonesia">
                            </div>
                            <div class="flex space-x-2">
                                <div class="flex-1">
                                    <label class="block mb-1 text-sm">Tahun</label>
                                    <input type="text" name="pendidikan[0][tahun_awal]"
                                        class="w-full border rounded p-2" placeholder="2018">
                                </div>
                                <div class="flex-1">
                                    <label class="block mb-1 text-sm">Sampai</label>
                                    <input type="text" name="pendidikan[0][tahun_akhir]"
                                        class="w-full border rounded p-2" placeholder="2022">
                                </div>
                            </div>
                        </div>
                    @endforelse
                </div>
            </div>

            {{-- Pengalaman Organisasi --}}
            <div class="bg-gray-50 p-4 rounded-lg mb-6">
                <div class="flex justify-between items-center mb-4">
                    <h2 class="text-lg font-semibold">Pengalaman Organisasi</h2>
                    <button type="button" id="add-organisasi"
                        class="bg-green-600 text-white px-3 py-1 rounded hover:bg-green-700">
                        + Tambah
                    </button>
                </div>
                <div id="organisasi-container">
                    @forelse($kandidat->pengalamanOrganisasi as $index => $organisasi)
                        <div class="organisasi-item grid grid-cols-1 md:grid-cols-4 gap-4 mb-4 p-3 bg-white rounded">
                            <div>
                                <label class="block mb-1 text-sm">Nama Organisasi</label>
                                <input type="text" name="organisasi[{{ $index }}][nama_organisasi]"
                                    value="{{ old("organisasi.$index.nama_organisasi", $organisasi->nama_organisasi) }}"
                                    class="w-full border rounded p-2" placeholder="Contoh: Himpunan Mahasiswa">
                            </div>
                            <div>
                                <label class="block mb-1 text-sm">Jabatan</label>
                                <input type="text" name="organisasi[{{ $index }}][jabatan]"
                                    value="{{ old("organisasi.$index.jabatan", $organisasi->jabatan) }}"
                                    class="w-full border rounded p-2" placeholder="Contoh: Ketua Umum">
                            </div>
                            <div>
                                <label class="block mb-1 text-sm">Tahun Mulai</label>
                                <input type="text" name="organisasi[{{ $index }}][tahun_awal]"
                                    value="{{ old("organisasi.$index.tahun_awal", $organisasi->tahun_awal) }}"
                                    class="w-full border rounded p-2" placeholder="2019">
                            </div>
                            <div>
                                <label class="block mb-1 text-sm">Tahun Selesai</label>
                                <input type="text" name="organisasi[{{ $index }}][tahun_akhir]"
                                    value="{{ old("organisasi.$index.tahun_akhir", $organisasi->tahun_akhir) }}"
                                    class="w-full border rounded p-2" placeholder="2021">
                            </div>
                            <div class="md:col-span-4">
                                <label class="block mb-1 text-sm">Deskripsi</label>
                                <textarea name="organisasi[{{ $index }}][deskripsi]" rows="2" class="w-full border rounded p-2">{{ old("organisasi.$index.deskripsi", $organisasi->deskripsi) }}</textarea>
                            </div>

                            <div class="md:col-span-4 text-right">
                                <button type="button" class="text-red-500 hover:text-red-700 remove-organisasi">
                                    <i data-feather="trash-2" class="w-4 h-4"></i>
                                </button>
                            </div>
                        </div>
                    @empty
                        <div class="organisasi-item grid grid-cols-1 md:grid-cols-4 gap-4 mb-4 p-3 bg-white rounded">
                            <div>
                                <label class="block mb-1 text-sm">Nama Organisasi</label>
                                <input type="text" name="organisasi[0][nama_organisasi]"
                                    class="w-full border rounded p-2" placeholder="Contoh: Himpunan Mahasiswa">
                            </div>
                            <div>
                                <label class="block mb-1 text-sm">Jabatan</label>
                                <input type="text" name="organisasi[0][jabatan]" class="w-full border rounded p-2"
                                    placeholder="Contoh: Ketua Umum">
                            </div>
                            <div>
                                <label class="block mb-1 text-sm">Tahun Mulai</label>
                                <input type="text" name="organisasi[0][tahun_awal]" class="w-full border rounded p-2"
                                    placeholder="2019">
                            </div>
                            <div>
                                <label class="block mb-1 text-sm">Tahun Selesai</label>
                                <input type="text" name="organisasi[0][tahun_akhir]" class="w-full border rounded p-2"
                                    placeholder="2021">
                            </div>
                        </div>
                    @endforelse
                </div>
            </div>

            {{-- Pengalaman Kerja --}}
            <div class="bg-gray-50 p-4 rounded-lg mb-6">
                <div class="flex justify-between items-center mb-4">
                    <h2 class="text-lg font-semibold">Pengalaman Kerja</h2>
                    <button type="button" id="add-kerja"
                        class="bg-green-600 text-white px-3 py-1 rounded hover:bg-green-700">
                        + Tambah
                    </button>
                </div>
                <div id="kerja-container">
                    @forelse($kandidat->pengalamanKerja as $index => $kerja)
                        <div class="kerja-item grid grid-cols-1 md:grid-cols-2 gap-4 mb-4 p-3 bg-white rounded">
                            <div>
                                <label class="block mb-1 text-sm">Pekerjaan</label>
                                <input type="text" name="pengalaman_kerja[{{ $index }}][jabatan_pekerjaan]"
                                    value="{{ old("pengalaman_kerja.$index.jabatan_pekerjaan", $kerja->jabatan_pekerjaan) }}"
                                    class="w-full border rounded p-2" placeholder="Contoh: Software Engineer">
                            </div>
                            <div>
                                <label class="block mb-1 text-sm">Perusahaan</label>
                                <input type="text" name="pengalaman_kerja[{{ $index }}][nama_perusahaan]"
                                    value="{{ old("pengalaman_kerja.$index.nama_perusahaan", $kerja->nama_perusahaan) }}"
                                    class="w-full border rounded p-2" placeholder="Contoh: PT. Teknologi Indonesia">
                            </div>
                            <div>
                                <label class="block mb-1 text-sm">Posisi</label>
                                <input type="text" name="pengalaman_kerja[{{ $index }}][posisi_pekerjaan]"
                                    value="{{ old("pengalaman_kerja.$index.posisi_pekerjaan", $kerja->posisi_pekerjaan) }}"
                                    class="w-full border rounded p-2" placeholder="Contoh: Software Engineer">
                            </div>
                            <div>
                                <label class="block mb-1 text-sm">Tahun Mulai</label>
                                <input type="text" name="pengalaman_kerja[{{ $index }}][tahun_awal]"
                                    value="{{ old("pengalaman_kerja.$index.tahun_awal", $kerja->tahun_awal) }}"
                                    class="w-full border rounded p-2" placeholder="2020">
                            </div>
                            <div>
                                <label class="block mb-1 text-sm">Tahun Selesai</label>
                                <input type="text" name="pengalaman_kerja[{{ $index }}][tahun_akhir]"
                                    value="{{ old("pengalaman_kerja.$index.tahun_akhir", $kerja->tahun_akhir) }}"
                                    class="w-full border rounded p-2" placeholder="2022">
                            </div>
                            <div class="md:col-span-2">
                                <label class="block mb-1 text-sm">Deskripsi</label>
                                <textarea name="pengalaman_kerja[{{ $index }}][deskripsi]" rows="2" class="w-full border rounded p-2">{{ old("pengalaman_kerja.$index.deskripsi", $kerja->deskripsi) }}</textarea>
                            </div>
                            <div class="md:col-span-2 text-right">
                                <button type="button" class="text-red-500 hover:text-red-700 remove-kerja">
                                    <i data-feather="trash-2" class="w-4 h-4"></i>
                                </button>
                            </div>
                        </div>
                    @empty
                        <div class="kerja-item grid grid-cols-1 md:grid-cols-2 gap-4 mb-4 p-3 bg-white rounded">
                            <div>
                                <label class="block mb-1 text-sm">Jabatan</label>
                                <input type="text" name="pengalaman_kerja[0][jabatan_pekerjaan]"
                                    class="w-full border rounded p-2" placeholder="Contoh: Software Engineer">
                            </div>
                            <div>
                                <label class="block mb-1 text-sm">Perusahaan</label>
                                <input type="text" name="pengalaman_kerja[0][nama_perusahaan]"
                                    class="w-full border rounded p-2" placeholder="Contoh: PT. Teknologi Indonesia">
                            </div>
                            <div>
                                <label class="block mb-1 text-sm">Posisi</label>
                                <input type="text" name="pengalaman_kerja[0][posisi_pekerjaan]"
                                    class="w-full border rounded p-2" placeholder="Contoh: Kota A, Kota B">
                            </div>
                            <div>
                                <label class="block mb-1 text-sm">Tahun Mulai</label>
                                <input type="text" name="pengalaman_kerja[0][tahun_awal]"
                                    class="w-full border rounded p-2" placeholder="2020">
                            </div>
                            <div>
                                <label class="block mb-1 text-sm">Tahun Selesai</label>
                                <input type="text" name="pengalaman_kerja[0][tahun_akhir]"
                                    class="w-full border rounded p-2" placeholder="2022">
                            </div>
                            <div class="md:col-span-2">
                                <label class="block mb-1 text-sm">Deskripsi</label>
                                <textarea name="pengalaman_kerja[0][deskripsi]" rows="2" class="w-full border rounded p-2"></textarea>
                            </div>
                        </div>
                    @endforelse
                </div>
            </div>


            {{-- Skills --}}
            <div class="bg-gray-50 p-4 rounded-lg mb-6">
                <div class="flex justify-between items-center mb-4">
                    <h2 class="text-lg font-semibold">Skills</h2>
                    <button type="button" id="add-skill"
                        class="bg-green-600 text-white px-3 py-1 rounded hover:bg-green-700">
                        + Tambah
                    </button>
                </div>
                <div id="skill-container">
                    @forelse($kandidat->skill as $index => $skill)
                        <div class="skill-item grid grid-cols-1 md:grid-cols-2 gap-4 mb-4 p-3 bg-white rounded">
                            <div>
                                <label class="block mb-1 text-sm">Nama Skill</label>
                                <input type="text" name="skills[{{ $index }}][skill]"
                                    value="{{ old("skills.$index.skill", $skill->skill) }}"
                                    class="w-full border rounded p-2" placeholder="Contoh: Front-End Developer">
                            </div>
                            <div>
                                <label class="block mb-1 text-sm">Tingkat Keahlian</label>
                                <select name="skills[{{ $index }}][experience_level]"
                                    class="w-full border rounded p-2">
                                    <option value="">Pilih Level</option>
                                    <option value="Pemula" {{ $skill->experience_level == 'Pemula' ? 'selected' : '' }}>
                                        Pemula</option>
                                    <option value="Menengah"
                                        {{ $skill->experience_level == 'Menengah' ? 'selected' : '' }}>Menengah</option>
                                    <option value="Ahli" {{ $skill->experience_level == 'Ahli' ? 'selected' : '' }}>Ahli
                                    </option>
                                </select>
                            </div>
                            <div class="md:col-span-2 text-right">
                                <button type="button" class="text-red-500 hover:text-red-700 remove-skill">
                                    <i data-feather="trash-2" class="w-4 h-4"></i>
                                </button>
                            </div>
                        </div>
                    @empty
                        <div class="skill-item grid grid-cols-1 md:grid-cols-2 gap-4 mb-4 p-3 bg-white rounded">
                            <div>
                                <label class="block mb-1 text-sm">Nama Skill</label>
                                <input type="text" name="skills[0][skill]" class="w-full border rounded p-2"
                                    placeholder="Contoh: Laravel">
                            </div>
                            <div>
                                <label class="block mb-1 text-sm">Tingkat Keahlian</label>
                                <select name="skills[0][experience_level]" class="w-full border rounded p-2">
                                    <option value="">Pilih Level</option>
                                    <option value="Pemula">Pemula</option>
                                    <option value="Menengah">Menengah</option>
                                    <option value="Ahli">Ahli</option>
                                </select>
                            </div>
                        </div>
                    @endforelse
                </div>
            </div>

            {{-- Media Sosial --}}
            <div class="bg-gray-50 p-4 rounded-lg mb-6">
                <h2 class="text-lg font-semibold mb-4">Media Sosial</h2>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div>
                        <label class="block mb-1">Instagram</label>
                        <input type="text" name="media_sosial[instagram]"
                            value="{{ old('media_sosial.instagram', optional($kandidat->socialMediaPelamar)->instagram) }}"
                            class="w-full border rounded p-2" placeholder="@username">
                    </div>
                    <div>
                        <label class="block mb-1">LinkedIn</label>
                        <input type="text" name="media_sosial[linkedin]"
                            value="{{ old('media_sosial.linkedin', optional($kandidat->socialMediaPelamar)->linkedin) }}"
                            class="w-full border rounded p-2" placeholder="username">
                    </div>
                    <div>
                        <label class="block mb-1">Website</label>
                        <input type="text" name="media_sosial[website]"
                            value="{{ old('media_sosial.website', optional($kandidat->socialMediaPelamar)->website) }}"
                            class="w-full border rounded p-2" placeholder="https://website.com">
                    </div>
                    <div>
                        <label class="block mb-1">Twitter</label>
                        <input type="text" name="media_sosial[twitter]"
                            value="{{ old('media_sosial.twitter', optional($kandidat->socialMediaPelamar)->twitter) }}"
                            class="w-full border rounded p-2" placeholder="@username">
                    </div>
                </div>
            </div>

            {{-- Tombol Aksi --}}
            <div class="flex justify-end space-x-3 mt-6">
                <a href="{{ route('sa.nonkandidat.index') }}"
                    class="px-4 py-2 rounded border border-gray-300 hover:bg-gray-100">
                    Batal
                </a>
                <button type="submit" class="bg-blue-600 text-white px-4 py-2 rounded hover:bg-blue-700">
                    Update Kandidat
                </button>
            </div>
        </form>
    </div>

    <script>
        // Preview gambar
        document.getElementById('image-upload').addEventListener('change', function(e) {
            if (e.target.files && e.target.files[0]) {
                const reader = new FileReader();
                reader.onload = function(e) {
                    document.getElementById('preview-image').src = e.target.result;
                }
                reader.readAsDataURL(e.target.files[0]);
            }
        });

        // Counter untuk index baru
        let pendidikanIndex = {{ $kandidat->riwayatPendidikan->count() }};
        let organisasiIndex = {{ $kandidat->pengalamanOrganisasi->count() }};
        let kerjaIndex = {{ $kandidat->pengalamanKerja->count() }};
        let skillIndex = {{ $kandidat->skill->count() }};

        // Tambah pendidikan
        document.getElementById('add-pendidikan').addEventListener('click', function() {
            const container = document.getElementById('pendidikan-container');
            const div = document.createElement('div');
            div.className = 'pendidikan-item grid grid-cols-1 md:grid-cols-4 gap-4 mb-4 p-3 bg-white rounded';
            div.innerHTML = `
        <div>
            <label class="block mb-1 text-sm">Pendidikan</label>
            <input type="text" name="pendidikan[${pendidikanIndex}][pendidikan]" 
                   class="w-full border rounded p-2" placeholder="Contoh: S1">
        </div>
        <div>
            <label class="block mb-1 text-sm">Jurusan</label>
            <input type="text" name="pendidikan[${pendidikanIndex}][jurusan]" 
                   class="w-full border rounded p-2" placeholder="Contoh: Teknik Informatika">
        </div>
        <div>
            <label class="block mb-1 text-sm">Asal</label>
            <input type="text" name="pendidikan[${pendidikanIndex}][asal_pendidikan]" 
                   class="w-full border rounded p-2" placeholder="Contoh: Universitas Indonesia">
        </div>
        <div class="flex space-x-2">
            <div class="flex-1">
                <label class="block mb-1 text-sm">Tahun</label>
                <input type="text" name="pendidikan[${pendidikanIndex}][tahun_awal]" 
                       class="w-full border rounded p-2" placeholder="2018">
            </div>
            <div class="flex-1">
                <label class="block mb-1 text-sm">Sampai</label>
                <input type="text" name="pendidikan[${pendidikanIndex}][tahun_akhir]" 
                       class="w-full border rounded p-2" placeholder="2022">
            </div>
        </div>
        <div class="md:col-span-4 text-right">
            <button type="button" class="text-red-500 hover:text-red-700 remove-pendidikan">
                <i data-feather="trash-2" class="w-4 h-4"></i>
            </button>
        </div>
    `;
            container.appendChild(div);
            pendidikanIndex++;
            feather.replace();

            // Tambah event listener untuk tombol hapus
            div.querySelector('.remove-pendidikan').addEventListener('click', function() {
                div.remove();
            });
        });

        // Tambah organisasi
        document.getElementById('add-organisasi').addEventListener('click', function() {
            const container = document.getElementById('organisasi-container');
            const div = document.createElement('div');
            div.className = 'organisasi-item grid grid-cols-1 md:grid-cols-4 gap-4 mb-4 p-3 bg-white rounded';
            div.innerHTML = `
        <div>
            <label class="block mb-1 text-sm">Nama Organisasi</label>
            <input type="text" name="organisasi[${organisasiIndex}][nama_organisasi]" 
                   class="w-full border rounded p-2" placeholder="Contoh: Himpunan Mahasiswa">
        </div>
        <div>
            <label class="block mb-1 text-sm">Jabatan</label>
            <input type="text" name="organisasi[${organisasiIndex}][jabatan]" 
                   class="w-full border rounded p-2" placeholder="Contoh: Ketua Umum">
        </div>
        <div>
            <label class="block mb-1 text-sm">Tahun Mulai</label>
            <input type="text" name="organisasi[${organisasiIndex}][tahun_awal]" 
                   class="w-full border rounded p-2" placeholder="2019">
        </div>
        <div>
            <label class="block mb-1 text-sm">Tahun Selesai</label>
            <input type="text" name="organisasi[${organisasiIndex}][tahun_akhir]" 
                   class="w-full border rounded p-2" placeholder="2021">
        </div>
        <div>
            <label class="block mb-1 text-sm">Deskripsi</label>
            <input type="text" name="organisasi[${organisasiIndex}][tahun_akhir]" 
                   class="w-full border rounded p-2" placeholder="Masukan pengalaman organisasimu">
        </div>
        <div class="md:col-span-4 text-right">
            <button type="button" class="text-red-500 hover:text-red-700 remove-organisasi">
                <i data-feather="trash-2" class="w-4 h-4"></i>
            </button>
        </div>
    `;
            container.appendChild(div);
            organisasiIndex++;
            feather.replace();

            // Tambah event listener untuk tombol hapus
            div.querySelector('.remove-organisasi').addEventListener('click', function() {
                div.remove();
            });
        });

        // Tambah pengalaman kerja
        document.getElementById('add-kerja').addEventListener('click', function() {
            const container = document.getElementById('kerja-container');
            const div = document.createElement('div');
            div.className = 'kerja-item grid grid-cols-1 md:grid-cols-2 gap-4 mb-4 p-3 bg-white rounded';
            div.innerHTML = `
        <div>
            <label class="block mb-1 text-sm">Pekerjaan</label>
            <input type="text" name="pengalaman_kerja[${kerjaIndex}][jabatan_pekerjaan]" 
                   class="w-full border rounded p-2" placeholder="Contoh: Software Engineer">
        </div>
        <div>
            <label class="block mb-1 text-sm">Perusahaan</label>
            <input type="text" name="pengalaman_kerja[${kerjaIndex}][nama_perusahaan]" 
                   class="w-full border rounded p-2" placeholder="Contoh: PT. Teknologi Indonesia">
        </div>
         <div>
            <label class="block mb-1 text-sm">Posisi</label>
            <input type="text" name="pengalaman_kerja[${kerjaIndex}][posisi_pekerjaan]" 
                   class="w-full border rounded p-2" placeholder="Contoh: Kota A, Kota B">
        </div>
        <div>
            <label class="block mb-1 text-sm">Tahun Mulai</label>
            <input type="text" name="pengalaman_kerja[${kerjaIndex}][tahun_awal]" 
                   class="w-full border rounded p-2" placeholder="2020">
        </div>
        <div>
            <label class="block mb-1 text-sm">Tahun Selesai</label>
            <input type="text" name="pengalaman_kerja[${kerjaIndex}][tahun_akhir]" 
                   class="w-full border rounded p-2" placeholder="2022">
        </div>
        <div class="md:col-span-2">
            <label class="block mb-1 text-sm">Deskripsi</label>
            <textarea name="pengalaman_kerja[${kerjaIndex}][deskripsi]" rows="2" 
                      class="w-full border rounded p-2"></textarea>
        </div>
        <div class="md:col-span-2 text-right">
            <button type="button" class="text-red-500 hover:text-red-700 remove-kerja">
                <i data-feather="trash-2" class="w-4 h-4"></i>
            </button>
        </div>
    `;
            container.appendChild(div);
            kerjaIndex++;
            feather.replace();

            // Tambah event listener untuk tombol hapus
            div.querySelector('.remove-kerja').addEventListener('click', function() {
                div.remove();
            });
        });

        // Tambah skill
        document.getElementById('add-skill').addEventListener('click', function() {
            const container = document.getElementById('skill-container');
            const div = document.createElement('div');
            div.className = 'skill-item grid grid-cols-1 md:grid-cols-2 gap-4 mb-4 p-3 bg-white rounded';
            div.innerHTML = `
        <div>
            <label class="block mb-1 text-sm">Nama Skill</label>
            <input type="text" name="skills[${skillIndex}][skill]" 
                   class="w-full border rounded p-2" placeholder="Contoh: Front-End Developer">
        </div>
        <div>
            <label class="block mb-1 text-sm">Tingkat Keahlian</label>
            <select name="skills[${skillIndex}][experience_level]" class="w-full border rounded p-2">
                <option value="">Pilih Level</option>
                <option value="Pemula">Pemula</option>
                <option value="Menengah">Menengah</option>
                <option value="Ahli">Ahli</option>
            </select>
        </div>
        <div class="md:col-span-2 text-right">
            <button type="button" class="text-red-500 hover:text-red-700 remove-skill">
                <i data-feather="trash-2" class="w-4 h-4"></i>
            </button>
        </div>
    `;
            container.appendChild(div);
            skillIndex++;
            feather.replace();

            // Tambah event listener untuk tombol hapus
            div.querySelector('.remove-skill').addEventListener('click', function() {
                div.remove();
            });
        });

        // Event listener untuk tombol hapus yang sudah ada
        document.querySelectorAll('.remove-pendidikan').forEach(button => {
            button.addEventListener('click', function() {
                button.closest('.pendidikan-item').remove();
            });
        });

        document.querySelectorAll('.remove-organisasi').forEach(button => {
            button.addEventListener('click', function() {
                button.closest('.organisasi-item').remove();
            });
        });

        document.querySelectorAll('.remove-kerja').forEach(button => {
            button.addEventListener('click', function() {
                button.closest('.kerja-item').remove();
            });
        });

        document.querySelectorAll('.remove-skill').forEach(button => {
            button.addEventListener('click', function() {
                button.closest('.skill-item').remove();
            });
        });

        // Inisialisasi Feather Icons
        document.addEventListener('DOMContentLoaded', function() {
            feather.replace();
        });
    </script>
@endsection
