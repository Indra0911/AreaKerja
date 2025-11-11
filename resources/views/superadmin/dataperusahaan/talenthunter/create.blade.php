@extends('superadmin.layouts.app')

@section('content')
    <!-- Header -->
    @include('superadmin.layouts.header', ['title' => 'Tambah Data Talent Hunter'])

    <div class="w-full bg-white rounded-lg mt-6 shadow-md border p-6">
        <!-- Company Header with Logo -->
        <div class="flex items-center mb-6">
             
            <h2 class="text-2xl font-bold">Tambah Talent Hunter</h2>
        </div>

        <form action="{{ route('sa.dtcompeny.talenthunter.store') }}" method="POST" class="space-y-4">
            @csrf

            <!-- Data Perusahaan -->
            <div class="bg-gray-50 p-4 rounded-lg">
                <h3 class="font-medium text-lg mb-3">Data Perusahaan</h3>
                <div class="grid grid-cols-1 gap-4">
                    <div>
                        <label class="block mb-1 font-medium">Nama Perusahaan<span class="text-red-500">*</span></label>
                        <input type="text" name="namaPerusahaan" value="{{ old('namaPerusahaan') }}" required
                            class="w-full border border-gray-300 rounded px-3 py-2 focus:outline-none focus:ring-2 focus:ring-orange-400">
                        @error('namaPerusahaan')
                            <span class="text-red-500 text-sm">{{ $message }}</span>
                        @enderror
                    </div>
                    
                    <div>
                        <label class="block mb-1 font-medium">Alamat<span class="text-red-500">*</span></label>
                        <textarea name="alamat" rows="2" required
                            class="w-full border border-gray-300 rounded px-3 py-2 focus:outline-none focus:ring-2 focus:ring-orange-400">{{ old('alamat') }}</textarea>
                        @error('alamat')
                            <span class="text-red-500 text-sm">{{ $message }}</span>
                        @enderror
                    </div>
                    
                    <div>
                        <label class="block mb-1 font-medium">Email<span class="text-red-500">*</span></label>
                        <input type="email" name="email" value="{{ old('email') }}" required
                            class="w-full border border-gray-300 rounded px-3 py-2 focus:outline-none focus:ring-2 focus:ring-orange-400">
                        @error('email')
                            <span class="text-red-500 text-sm">{{ $message }}</span>
                        @enderror
                    </div>
                    
                    <div>
                        <label class="block mb-1 font-medium">No. Telepon<span class="text-red-500">*</span></label>
                        <input type="text" name="no_tlp" value="{{ old('no_tlp') }}" required
                            class="w-full border border-gray-300 rounded px-3 py-2 focus:outline-none focus:ring-2 focus:ring-orange-400">
                        @error('no_tlp')
                            <span class="text-red-500 text-sm">{{ $message }}</span>
                        @enderror
                    </div>
                    
                    <div>
                        <label class="block mb-1 font-medium">Deskripsi Perusahaan</label>
                        <textarea name="deskripsi" rows="3"
                            class="w-full border border-gray-300 rounded px-3 py-2 focus:outline-none focus:ring-2 focus:ring-orange-400">{{ old('deskripsi') }}</textarea>
                        @error('deskripsi')
                            <span class="text-red-500 text-sm">{{ $message }}</span>
                        @enderror
                    </div>
                    
                    <div>
                        <label class="block mb-1 font-medium">Culture Perusahaan</label>
                        <textarea name="pengalaman_kerja" rows="3"
                            class="w-full border border-gray-300 rounded px-3 py-2 focus:outline-none focus:ring-2 focus:ring-orange-400">{{ old('pengalaman_kerja') }}</textarea>
                        @error('pengalaman_kerja')
                            <span class="text-red-500 text-sm">{{ $message }}</span>
                        @enderror
                    </div>
                </div>
            </div>

            <!-- Kriteria Kandidat -->
            <div class="bg-gray-50 p-4 rounded-lg">
                <h3 class="font-medium text-lg mb-3">Kriteria Kandidat</h3>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div>
                        <label class="block mb-1 font-medium">Posisi yang dibutuhkan<span class="text-red-500">*</span></label>
                        <input type="text" name="posisi" value="{{ old('posisi') }}" required
                            class="w-full border border-gray-300 rounded px-3 py-2 focus:outline-none focus:ring-2 focus:ring-orange-400">
                        @error('posisi')
                            <span class="text-red-500 text-sm">{{ $message }}</span>
                        @enderror
                    </div>
                    
                    <div>
                        <label class="block mb-1 font-medium">Gender<span class="text-red-500">*</span></label>
                        <div class="flex items-center gap-4">
                            <label class="flex items-center gap-1">
                                <input type="radio" name="gender" value="L" class="text-orange-500" {{ old('gender') == 'L' ? 'checked' : '' }}>
                                Laki-Laki
                            </label>
                            <label class="flex items-center gap-1">
                                <input type="radio" name="gender" value="P" class="text-orange-500" {{ old('gender') == 'P' ? 'checked' : '' }}>
                                Perempuan
                            </label>
                        </div>
                        @error('gender')
                            <span class="text-red-500 text-sm">{{ $message }}</span>
                        @enderror
                    </div>
                    
                    <div class="md:col-span-2">
                        <label class="block mb-1 font-medium">Gaji<span class="text-red-500">*</span></label>
                        <div class="flex items-center gap-2">
                            <input type="number" name="gaji_awal" placeholder="Min" value="{{ old('gaji_awal') }}" required
                                class="w-1/2 border border-gray-300 rounded px-3 py-2 focus:outline-none focus:ring-2 focus:ring-orange-400">
                            <input type="number" name="gaji_akhir" placeholder="Max" value="{{ old('gaji_akhir') }}" required
                                class="w-1/2 border border-gray-300 rounded px-3 py-2 focus:outline-none focus:ring-2 focus:ring-orange-400">
                        </div>
                        @error('gaji_awal')
                            <span class="text-red-500 text-sm">{{ $message }}</span>
                        @enderror
                        @error('gaji_akhir')
                            <span class="text-red-500 text-sm">{{ $message }}</span>
                        @enderror
                    </div>
                </div>
            </div>

            <!-- Tombol -->
            <div class="flex justify-end gap-3 mt-6">
                <button type="submit"
                    class="bg-green-500 hover:bg-green-600 text-white px-4 py-2 rounded">Simpan</button>
                <a href="{{ route('sa.dtcompeny.talenthunter.index') }}"
                    class="bg-red-500 hover:bg-red-600 text-white px-4 py-2 rounded">Batal</a>
            </div>
        </form>
    </div>

    <!-- Notifikasi -->
    @if (session('success'))
        <div id="notification-success"
            class="fixed top-4 right-4 bg-green-100 border border-green-400 text-green-700 px-6 py-3 rounded-lg shadow-lg z-50 flex items-center gap-2 transform transition-all duration-500 translate-x-0">
            <img src="{{ asset('icon/sip.png') }}" alt="Success" class="h-6 w-6">
            <span>{{ session('success') }}</span>
            <button onclick="this.parentElement.remove()" class="ml-4 text-green-500 hover:text-green-700">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" viewBox="0 0 20 20" fill="currentColor">
                    <path fill-rule="evenodd"
                        d="M4.293 4.293a1 1 0 011.414 0L10 8.586l4.293-4.293a1 1 0 111.414 1.414L11.414 10l4.293 4.293a1 1 0 01-1.414 1.414L10 11.414l-4.293 4.293a1 1 0 01-1.414-1.414L8.586 10 4.293 5.707a1 1 0 010-1.414z"
                        clip-rule="evenodd" />
                </svg>
            </button>
        </div>
    @endif

    @if (session('error'))
        <div id="notification-error"
            class="fixed top-4 right-4 bg-red-100 border border-red-400 text-red-700 px-6 py-3 rounded-lg shadow-lg z-50 flex items-center gap-2 transform transition-all duration-500 translate-x-0">
            <img src="{{ asset('icon/error.png') }}" alt="Error" class="h-6 w-6">
            <span>{{ session('error') }}</span>
            <button onclick="this.parentElement.remove()" class="ml-4 text-red-500 hover:text-red-700">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" viewBox="0 0 20 20" fill="currentColor">
                    <path fill-rule="evenodd"
                        d="M4.293 4.293a1 1 0 011.414 0L10 8.586l4.293-4.293a1 1 0 111.414 1.414L11.414 10l4.293 4.293a1 1 0 01-1.414 1.414L10 11.414l-4.293 4.293a1 1 0 01-1.414-1.414L8.586 10 4.293 5.707a1 1 0 010-1.414z"
                        clip-rule="evenodd" />
                </svg>
            </button>
        </div>
    @endif

    @push('scripts')
        <script>
            document.addEventListener('DOMContentLoaded', function() {
                const notifications = document.querySelectorAll('#notification-success, #notification-error');

                notifications.forEach(notification => {
                    // Mulai dengan animasi masuk
                    notification.classList.remove('translate-x-full');
                    notification.classList.add('translate-x-0');

                    // Atur timer untuk menghilangkan notifikasi
                    const timeoutId = setTimeout(() => {
                        fadeOut(notification);
                    }, 3000); // 3 detik

                    // Hapus timer jika notifikasi ditutup manual
                    notification.querySelector('button')?.addEventListener('click', () => {
                        clearTimeout(timeoutId);
                        fadeOut(notification);
                    });
                });

                function fadeOut(element) {
                    element.classList.add('opacity-0');
                    element.classList.add('translate-x-full');
                    setTimeout(() => element.remove(), 500);
                }
            });
        </script>
    @endpush
@endsection