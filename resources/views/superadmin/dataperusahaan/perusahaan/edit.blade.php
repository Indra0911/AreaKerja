@extends('superadmin.layouts.app')

@section('content')
    <!-- Header -->
    @include('superadmin.layouts.header', ['title' => 'Edit Perusahaan'])

    <div class="max-w-3xl mx-auto bg-white p-6 border rounded shadow-sm text-sm mt-6">

        <!-- Logo dan Upload -->
        <form action="{{ route('sa.dtcompeny.perusahaan.update', $perusahaan->id) }}" method="POST"
            enctype="multipart/form-data" id="formPerusahaan">
            @csrf
            @method('PUT')
            <div class="flex items-center gap-4 mb-6">
                <div class="w-20 h-20 rounded-full bg-gray-200 flex items-center justify-center overflow-hidden">
                    <img id="logoPreview"
                        src="{{ $perusahaan->img_profile == 'blank.png' ? asset('img/blank.png') : asset('storage/' . $perusahaan->img_profile) }}"
                        alt="Logo Perusahaan" class="object-cover w-full h-full">
                </div>
                <div class="flex gap-2">
                    <label for="img_profile"
                        class="bg-orange-500 hover:bg-orange-600 text-white px-3 py-1 rounded cursor-pointer text-xs">
                        Upload
                    </label>
                    <input type="file" id="img_profile" name="img_profile" class="hidden" onchange="previewLogo(event)">
                    <button type="button" onclick="resetLogo()"
                        class="bg-gray-200 hover:bg-gray-300 text-gray-800 px-3 py-1 rounded text-xs">
                        Hapus
                    </button>
                </div>
            </div>


            <!-- INFORMASI USER -->
            <h3 class="text-sm font-bold text-gray-700 mb-2">Informasi User</h3>
            <div class="space-y-3 mb-6">
                <div>
                    <label class="block font-semibold text-gray-700 mb-1">Username *</label>
                    <input type="text" name="username" value="{{ old('username', $perusahaan->user->username) }}"
                        required
                        class="w-full border border-gray-300 px-3 py-1.5 rounded focus:outline-none focus:ring focus:border-orange-400">
                    @error('username')
                        <span class="text-red-500 text-xs">{{ $message }}</span>
                    @enderror
                </div>
                <div>
                    <label class="block font-semibold text-gray-700 mb-1">Email *</label>
                    <input type="email" name="email" value="{{ old('email', $perusahaan->user->email) }}" required
                        class="w-full border border-gray-300 px-3 py-1.5 rounded focus:outline-none focus:ring focus:border-orange-400">
                    @error('email')
                        <span class="text-red-500 text-xs">{{ $message }}</span>
                    @enderror
                </div>
                <div>
                    <label class="block font-semibold text-gray-700 mb-1">Kata Sandi (Kosongkan jika tidak ingin
                        mengubah)</label>
                    <input type="password" name="password" id="password"
                        class="w-full border border-gray-300 px-3 py-1.5 rounded focus:outline-none focus:ring focus:border-orange-400">
                    @error('password')
                        <span class="text-red-500 text-xs">{{ $message }}</span>
                    @enderror
                </div>
                <div>
                    <label class="block font-semibold text-gray-700 mb-1">Konfirmasi Kata Sandi</label>
                    <input type="password" name="password_confirmation" id="password_confirmation"
                        class="w-full border border-gray-300 px-3 py-1.5 rounded focus:outline-none focus:ring focus:border-orange-400">
                    @error('password_confirmation')
                        <span class="text-red-500 text-xs">{{ $message }}</span>
                    @enderror
                    <span id="passwordError" class="text-red-500 text-xs hidden">Kata sandi tidak cocok</span>
                </div>
            </div>

            <!-- DATA PERUSAHAAN -->
            <h3 class="text-sm font-bold text-gray-700 mb-2">Data Perusahaan</h3>
            <div class="space-y-3 mb-6">
                <div>
                    <label class="block font-semibold text-gray-700 mb-1">Nama Perusahaan *</label>
                    <input type="text" name="namaPerusahaan"
                        value="{{ old('namaPerusahaan', $perusahaan->namaPerusahaan) }}" required
                        class="w-full border border-gray-300 px-3 py-1.5 rounded focus:outline-none focus:ring focus:border-orange-400">
                    @error('namaPerusahaan')
                        <span class="text-red-500 text-xs">{{ $message }}</span>
                    @enderror
                </div>
                <div>
                    <label class="block font-semibold text-gray-700 mb-1">Legalitas</label>
                    <input type="text" name="legalitas" value="{{ old('legalitas', $perusahaan->legalitas) }}"
                        class="w-full border border-gray-300 px-3 py-1.5 rounded focus:outline-none focus:ring focus:border-orange-400">
                    @error('legalitas')
                        <span class="text-red-500 text-xs">{{ $message }}</span>
                    @enderror
                </div>
                <div>
                    <label class="block font-semibold text-gray-700 mb-1">Deskripsi Perusahaan</label>
                    <textarea name="deskripsi" rows="2"
                        class="w-full border border-gray-300 px-3 py-1.5 rounded focus:outline-none focus:ring focus:border-orange-400">{{ old('deskripsi', $perusahaan->deskripsi) }}</textarea>
                    @error('deskripsi')
                        <span class="text-red-500 text-xs">{{ $message }}</span>
                    @enderror
                </div>
                <div>
                    <label class="block font-semibold text-gray-700 mb-1">Visi</label>
                    <textarea name="visi" rows="2"
                        class="w-full border border-gray-300 px-3 py-1.5 rounded focus:outline-none focus:ring focus:border-orange-400">{{ old('visi', $perusahaan->visi) }}</textarea>
                    @error('visi')
                        <span class="text-red-500 text-xs">{{ $message }}</span>
                    @enderror
                </div>
                <div>
                    <label class="block font-semibold text-gray-700 mb-1">Misi</label>
                    <textarea name="misi" rows="2"
                        class="w-full border border-gray-300 px-3 py-1.5 rounded focus:outline-none focus:ring focus:border-orange-400">{{ old('misi', $perusahaan->misi) }}</textarea>
                    @error('misi')
                        <span class="text-red-500 text-xs">{{ $message }}</span>
                    @enderror
                </div>
            </div>

            <!-- NOMOR TELEPON -->
            <h3 class="text-sm font-bold text-gray-700 mb-2">Nomor Telepon</h3>
            <div class="space-y-3 mb-6">
                <div>
                    <label class="block font-semibold text-gray-700 mb-1">No. Perusahaan</label>
                    <input type="text" name="teleponPerusahaan"
                        value="{{ old('teleponPerusahaan', $perusahaan->teleponPerusahaan) }}"
                        class="w-full border border-gray-300 px-3 py-1.5 rounded focus:outline-none focus:ring focus:border-orange-400">
                    @error('teleponPerusahaan')
                        <span class="text-red-500 text-xs">{{ $message }}</span>
                    @enderror
                </div>
                <div>
                    <label class="block font-semibold text-gray-700 mb-1">No. WhatsApp</label>
                    <input type="text" name="whatsapp" value="{{ old('whatsapp', $perusahaan->whatsapp) }}"
                        class="w-full border border-gray-300 px-3 py-1.5 rounded focus:outline-none focus:ring focus:border-orange-400">
                    @error('whatsapp')
                        <span class="text-red-500 text-xs">{{ $message }}</span>
                    @enderror
                </div>
            </div>

            <!-- ALAMAT PERUSAHAAN -->
            <h3 class="text-sm font-bold text-gray-700 mb-2">Alamat Perusahaan</h3>
            <div class="space-y-3 mb-8">
                <div>
                    <label class="block font-semibold text-gray-700 mb-1">Label Alamat</label>
                    <input type="text" name="alamat_label"
                        value="{{ old('alamat_label', $perusahaan->alamats->first()->label ?? '') }}"
                        placeholder="contoh: Kantor Pusat, Cabang, Gudang"
                        class="w-full border border-gray-300 px-3 py-1.5 rounded focus:outline-none focus:ring focus:border-orange-400">
                    @error('alamat_label')
                        <span class="text-red-500 text-xs">{{ $message }}</span>
                    @enderror
                </div>
                <div>
                    <label class="block font-semibold text-gray-700 mb-1">Detail Alamat</label>
                    <textarea name="alamat_detail" rows="2"
                        class="w-full border border-gray-300 px-3 py-1.5 rounded focus:outline-none focus:ring focus:border-orange-400">{{ old('alamat_detail', $perusahaan->alamats->first()->detail ?? '') }}</textarea>
                    @error('alamat_detail')
                        <span class="text-red-500 text-xs">{{ $message }}</span>
                    @enderror
                </div>
                <div class="grid grid-cols-2 gap-4">
                    <div>
                        <label class="block font-semibold text-gray-700 mb-1">Desa</label>
                        <input type="text" name="alamat_desa"
                            value="{{ old('alamat_desa', $perusahaan->alamats->first()->desa ?? '') }}"
                            class="w-full border border-gray-300 px-3 py-1.5 rounded focus:outline-none focus:ring focus:border-orange-400">
                        @error('alamat_desa')
                            <span class="text-red-500 text-xs">{{ $message }}</span>
                        @enderror
                    </div>
                    <div>
                        <label class="block font-semibold text-gray-700 mb-1">Kecamatan</label>
                        <input type="text" name="alamat_kecamatan"
                            value="{{ old('alamat_kecamatan', $perusahaan->alamats->first()->kecamatan ?? '') }}"
                            class="w-full border border-gray-300 px-3 py-1.5 rounded focus:outline-none focus:ring focus:border-orange-400">
                        @error('alamat_kecamatan')
                            <span class="text-red-500 text-xs">{{ $message }}</span>
                        @enderror
                    </div>
                </div>
                <div class="grid grid-cols-2 gap-4">
                    <div>
                        <label class="block font-semibold text-gray-700 mb-1">Kota</label>
                        <input type="text" name="alamat_kota"
                            value="{{ old('alamat_kota', $perusahaan->alamats->first()->kota ?? '') }}"
                            class="w-full border border-gray-300 px-3 py-1.5 rounded focus:outline-none focus:ring focus:border-orange-400">
                        @error('alamat_kota')
                            <span class="text-red-500 text-xs">{{ $message }}</span>
                        @enderror
                    </div>
                    <div>
                        <label class="block font-semibold text-gray-700 mb-1">Provinsi</label>
                        <input type="text" name="alamat_provinsi"
                            value="{{ old('alamat_provinsi', $perusahaan->alamats->first()->provinsi ?? '') }}"
                            class="w-full border border-gray-300 px-3 py-1.5 rounded focus:outline-none focus:ring focus:border-orange-400">
                        @error('alamat_provinsi')
                            <span class="text-red-500 text-xs">{{ $message }}</span>
                        @enderror
                    </div>
                </div>
                <div>
                    <label class="block font-semibold text-gray-700 mb-1">Kode Pos</label>
                    <input type="text" name="alamat_kode_pos"
                        value="{{ old('alamat_kode_pos', $perusahaan->alamats->first()->kode_pos ?? '') }}"
                        class="w-full border border-gray-300 px-3 py-1.5 rounded focus:outline-none focus:ring focus:border-orange-400">
                    @error('alamat_kode_pos')
                        <span class="text-red-500 text-xs">{{ $message }}</span>
                    @enderror
                </div>
                <div>
                    <div class="flex items-center">
                        <input type="checkbox" name="alamat_utama" id="alamat_utama" value="1"
                            {{ $perusahaan->alamats->first()->utama ?? false ? 'checked' : '' }}
                            class="h-4 w-4 text-orange-600 focus:ring-orange-500 border-gray-300 rounded">
                        <label for="alamat_utama" class="ml-2 block text-sm text-gray-700">
                            Jadikan sebagai alamat utama
                        </label>
                    </div>
                    <input type="hidden" name="alamat_utama" value="0">
                </div>
            </div>

            <!-- TOMBOL -->
            <div class="flex justify-center gap-4">
                <button type="submit"
                    class="bg-orange-500 hover:bg-orange-600 text-white text-sm px-6 py-1.5 rounded">Simpan
                    Perubahan</button>
                <a href="{{ route('sa.dtcompeny.perusahaan.index') }}"
                    class="bg-orange-100 hover:bg-orange-200 text-orange-600 text-sm px-6 py-1.5 rounded border border-orange-300">Batal</a>
            </div>
        </form>
    </div>

    <!-- Script -->
    <script>
        function previewLogo(event) {
            const reader = new FileReader();
            reader.onload = function() {
                document.getElementById('logoPreview').src = reader.result;
            };
            if (event.target.files[0]) {
                reader.readAsDataURL(event.target.files[0]);
            }
        }

        function resetLogo() {
            document.getElementById('logoPreview').src = "{{ asset('img/blank.png') }}";
            document.getElementById('img_profile').value = null;
        }

        // Validasi password
        document.getElementById('password_confirmation').addEventListener('input', function() {
            const password = document.getElementById('password').value;
            const passwordConfirmation = this.value;
            const errorElement = document.getElementById('passwordError');

            if (password !== passwordConfirmation) {
                errorElement.classList.remove('hidden');
            } else {
                errorElement.classList.add('hidden');
            }
        });

        // Handle checkbox alamat_utama
        document.getElementById('alamat_utama').addEventListener('change', function() {
            const hiddenInput = document.querySelector('input[name="alamat_utama"][type="hidden"]');
            if (this.checked) {
                hiddenInput.disabled = true;
            } else {
                hiddenInput.disabled = false;
            }
        });

        // Form validation before submit
        document.getElementById('formPerusahaan').addEventListener('submit', function(event) {
            const password = document.getElementById('password').value;
            const passwordConfirmation = document.getElementById('password_confirmation').value;
            const errorElement = document.getElementById('passwordError');

            // Hanya validasi password jika field password diisi
            if (password && password !== passwordConfirmation) {
                errorElement.classList.remove('hidden');
                event.preventDefault();
            }
        });
    </script>
@endsection
