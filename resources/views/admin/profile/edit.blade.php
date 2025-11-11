@extends('admin.layouts.app')
@section('content')
    @include('admin.layouts.header', ['title' => 'Prfile'])

    <div class="p-6">
        <!-- Form -->
        <form action="{{ route('admin.profile.update', $admin->id) }}" method="POST" enctype="multipart/form-data" class="space-y-4">
            @csrf
            @method('PUT')

            <!-- Card -->
            <div class="bg-white border border-gray-400 rounded-xl p-6 shadow-sm">

                <!-- Profile Info -->
                <div class="flex items-center gap-4 mb-6">
                    <!-- Foto Profil -->
                    <img id="preview-image"
                        src="{{ $admin && $admin->img_profile ? asset('storage/' . $admin->img_profile) : asset('img/non-profil.jpg') }}"
                        alt="Profile" class="w-20 h-20 rounded-full mb-2 object-cover">

                    <div>
                        <p class="font-medium">{{ Auth::user()->username ?? 'Admin' }}</p>
                        <p class="text-sm text-gray-500">{{ Auth::user()->email ?? '' }}</p>
                    </div>

                    <!-- Tombol Aksi -->
                    <div class="flex flex-col space-y-2">
                        <!-- Upload -->
                        <label for="img_profile"
                            class="cursor-pointer bg-gray-600 hover:bg-gray-700 text-white font-medium py-2 px-4 rounded flex items-center justify-center">
                            <i data-feather="download" class="w-5 h-5 text-white mr-3"></i>
                            Upload
                        </label>
                        <input id="img_profile" type="file" name="img_profile" class="hidden" accept="image/*"
                            onchange="previewFile(this)">

                        <!-- Remove -->
                        <button type="button" onclick="removePreview()"
                            class="border border-gray-400 hover:bg-gray-100 text-gray-700 font-medium py-2 px-4 rounded flex items-center justify-center">
                            <i data-feather="trash-2" class="w-5 h-5 text-black mr-3"></i>
                            Remove
                        </button>
                    </div>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <!-- Email -->
                    <div>
                        <label class="block text-sm font-medium mb-1">Email</label>
                        <input type="email" name="email"
                            value="{{ old('email', $admin->user->email ?? Auth::user()->email) }}"
                            class="w-full border border-gray-400 rounded-lg px-3 py-2 focus:ring focus:ring-gray-300 focus:outline-none">
                    </div>

                    <!-- Username -->
                    <div>
                        <label class="block text-sm font-medium mb-1">Username</label>
                        <input type="text" name="username"
                            value="{{ old('username', $admin->user->username ?? Auth::user()->username) }}"
                            class="w-full border border-gray-400 rounded-lg px-3 py-2 focus:ring focus:ring-gray-300 focus:outline-none">
                    </div>
                </div>

                <!-- Nama Lengkap -->
                <div>
                    <label class="block text-sm font-medium mb-1">Nama Lengkap</label>
                    <input type="text" name="nama_lengkap" value="{{ old('nama_lengkap', $admin->nama_lengkap ?? '') }}"
                        class="w-full border border-gray-400 rounded-lg px-3 py-2 focus:ring focus:ring-gray-300 focus:outline-none">
                </div>

                <!-- Provinsi, Kota, Kecamatan -->
                <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                    <div>
                        <label class="block text-sm font-medium mb-1">Provinsi</label>
                        <select name="provinsi"
                            class="w-full border border-gray-400 rounded-lg px-3 py-2 focus:ring focus:ring-gray-300 focus:outline-none">
                            <option value="">-- Pilih Provinsi --</option>
                            <option value="DI Yogyakarta"
                                {{ old('provinsi', $admin->provinsi ?? '') == 'DI Yogyakarta' ? 'selected' : '' }}>DI
                                Yogyakarta
                            </option>
                            <option value="Jawa Tengah"
                                {{ old('provinsi', $admin->provinsi ?? '') == 'Jawa Tengah' ? 'selected' : '' }}>Jawa
                                Tengah
                            </option>
                            <option value="Jawa Timur"
                                {{ old('provinsi', $admin->provinsi ?? '') == 'Jawa Timur' ? 'selected' : '' }}>Jawa Timur
                            </option>
                            <option value="Jawa Barat"
                                {{ old('provinsi', $admin->provinsi ?? '') == 'Jawa Barat' ? 'selected' : '' }}>Jawa Barat
                            </option>
                        </select>
                    </div>
                    <div>
                        <label class="block text-sm font-medium mb-1">Kota/Kabupaten</label>
                        <select name="kota"
                            class="w-full border border-gray-400 rounded-lg px-3 py-2 focus:ring focus:ring-gray-300 focus:outline-none">
                            <option value="">-- Pilih Kota/Kabupaten --</option>
                            <option value="Sleman" {{ old('kota', $admin->kota ?? '') == 'Sleman' ? 'selected' : '' }}>
                                Sleman</option>
                            <option value="Yogyakarta"
                                {{ old('kota', $admin->kota ?? '') == 'Yogyakarta' ? 'selected' : '' }}>Yogyakarta</option>
                            <option value="Bantul" {{ old('kota', $admin->kota ?? '') == 'Bantul' ? 'selected' : '' }}>
                                Bantul</option>
                            <option value="Gunungkidul"
                                {{ old('kota', $admin->kota ?? '') == 'Gunungkidul' ? 'selected' : '' }}>Gunungkidul
                            </option>
                            <option value="Kulon Progo"
                                {{ old('kota', $admin->kota ?? '') == 'Kulon Progo' ? 'selected' : '' }}>Kulon Progo
                            </option>
                        </select>
                    </div>

                    <div>
                        <label class="block text-sm font-medium mb-1">Kecamatan</label>
                        <select name="kecamatan"
                            class="w-full border border-gray-400 rounded-lg px-3 py-2 focus:ring focus:ring-gray-300 focus:outline-none">
                            <option value="">-- Pilih Kecamatan --</option>
                            <option value="Depok"
                                {{ old('kecamatan', $admin->kecamatan ?? '') == 'Depok' ? 'selected' : '' }}>Depok</option>
                            <option value="Mlati"
                                {{ old('kecamatan', $admin->kecamatan ?? '') == 'Mlati' ? 'selected' : '' }}>Mlati</option>
                            <option value="Ngaglik"
                                {{ old('kecamatan', $admin->kecamatan ?? '') == 'Ngaglik' ? 'selected' : '' }}>Ngaglik
                            </option>
                            <option value="Gamping"
                                {{ old('kecamatan', $admin->kecamatan ?? '') == 'Gamping' ? 'selected' : '' }}>Gamping
                            </option>
                            <option value="Sleman"
                                {{ old('kecamatan', $admin->kecamatan ?? '') == 'Sleman' ? 'selected' : '' }}>Sleman
                            </option>
                        </select>
                    </div>
                </div>

                <!-- Desa dan Kode Pos -->
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-sm font-medium mb-1">Desa</label>
                        <input type="text" name="desa" value="{{ old('desa', $admin->desa ?? '-') }}"
                            class="w-full border border-gray-400 rounded-lg px-3 py-2 focus:ring focus:ring-gray-300 focus:outline-none">
                    </div>
                    <div>
                        <label class="block text-sm font-medium mb-1">Kode Pos</label>
                        <input type="text" name="kode_pos" value="{{ old('kode_pos', $admin->kode_pos ?? '-') }}"
                            class="w-full border border-gray-400 rounded-lg px-3 py-2 focus:ring focus:ring-gray-300 focus:outline-none">
                    </div>
                </div>

                <!-- Detail Alamat -->
                <div>
                    <label class="block text-sm font-medium mb-1">Detail Alamat</label>
                    <textarea name="detail_alamat"
                        class="w-full border border-gray-400 rounded-lg px-3 py-2 focus:ring focus:ring-gray-300 focus:outline-none">{{ old('detail_alamat', $admin->detail_alamat ?? '-') }}</textarea>
                </div>

                <!-- Button -->
                <div class="flex justify-center pt-4">
                    <div class="flex justify-between gap-3">
                        <a href="{{ route('admin.profile.index') }}"
                            class="w-32 bg-red-500 text-white text-center font-medium px-4 py-2 rounded-lg">
                            Batal
                        </a>
                        <button type="submit"
                            class="w-32 bg-green-500 text-white text-center font-medium px-4 py-2 rounded-lg">
                            Simpan
                        </button>
                    </div>
                </div>
            </div>
            <!-- Script Preview -->
            <script>
                function previewFile(input) {
                    const file = input.files[0];
                    if (file) {
                        const reader = new FileReader();
                        reader.onload = function(e) {
                            document.getElementById('preview-image').src = e.target.result;
                        };
                        reader.readAsDataURL(file);
                    }
                }

                function removePreview() {
                    // kosongkan input file
                    document.getElementById('img_profile').value = '';
                    // kembalikan ke foto default
                    document.getElementById('preview-image').src = "{{ asset('img/non-profil.jpg') }}";
                }
            </script>
        </form>
    </div>
@endsection
