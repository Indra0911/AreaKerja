@extends('publik.layouts.app')

@section('content')
<div class="max-w-6xl mx-auto px-6 py-8" x-data="{ showPopup: false, showPopupUnduh: false }">
    <!-- Header -->
    <div class="flex justify-between items-center mb-6">
        <h2 class="text-2xl font-bold text-gray-800">Profil Akun</h2>
    </div>

    {{-- BARIS PERTAMA --}}
    <div class="flex items-center gap-6 border-[1.5px] border-orange-500 rounded-lg pb-6 mb-6 p-4">
        <div class="relative inline-block">
            <img src="{{ asset('img/99.jpg') }}" alt="Foto Profil"
                class="w-20 h-20 rounded-full object-cover border">
        
            <!-- Icon Pensil -->
            <button class="absolute bottom-1 right-1 bg-orange-500 p-1 rounded-full shadow hover:bg-orange-600 transition">
                <i data-feather="edit-2" class="w-3 h-3 text-white"></i>
            </button>
        </div>
    
        <!-- Menu Status Pelamar -->
        <div class="mt-3 flex gap-3 text-sm font-medium">
            <button class="px-3 py-1 rounded-lg bg-orange-500 text-white hover:bg-orange-600 transition">
                Pelamar Aktif
            </button>
            <button class="px-3 py-1 rounded-lg border border-orange-500 text-orange-500 hover:bg-orange-500 hover:text-white transition">
                Pelamar Tidak Aktif
            </button>
        </div>

        <div class="flex gap-2">
            <!-- Tombol Upload -->
            <button class="group flex items-center gap-2 px-3 py-1.5 text-sm border border-gray-300 rounded-lg hover:border-orange-500 hover:text-orange-500 transition">
                <i data-feather="upload" class="w-3.5 h-3.5 text-gray-500 group-hover:text-orange-500"></i>
                <span>Upload</span>
            </button>
        
            <!-- Tombol Remove -->
            <button class="group flex items-center gap-2 px-3 py-1.5 text-sm border border-gray-300 rounded-lg hover:border-orange-500 hover:text-orange-500 transition">
                <i data-feather="trash-2" class="w-3.5 h-3.5 text-gray-500 group-hover:text-orange-500"></i>
                <span>Remove</span>
            </button>
        </div>          

        <div class="ml-auto flex gap-3">
            <!-- Tombol Unduh CV memunculkan popup -->
            <a href="{{ route('profil.pelamar') }}"
               @click.prevent="showPopupUnduh = true"
               class="px-3 py-1.5 bg-orange-500 text-white rounded-lg hover:bg-orange-600">
                Unduh CV
            </a>

            <!-- Tombol Simpan memunculkan popup -->
            <a href="{{ route('profil.pelamar') }}"
               @click.prevent="showPopup = true"
               class="px-3 py-1.5 bg-green-500 text-white rounded-lg hover:bg-green-600">
                Simpan
            </a>
        </div>
    </div>

    {{-- >>> Popup Simpan Berhasil <<< --}}
    <div x-show="showPopup" x-transition 
         @click.self="showPopup = false"
         class="fixed inset-0 flex items-center justify-center bg-black bg-opacity-50 z-50">
        <div class="bg-white rounded-xl shadow-lg p-8 max-w-sm w-full text-center relative">
            <img src="{{ asset('icon/berhasil.png') }}" 
                 alt="Ilustrasi" class="w-32 mx-auto mb-4">
            <h2 class="text-lg font-semibold text-gray-800">
                Data Anda Berhasil Disimpan!
            </h2>
            <p class="text-sm text-gray-500 mt-1">
                Data yang disimpan otomatis akan tampil di profil anda
            </p>
            <a href="{{ route('profil.pelamar') }}" 
               class="mt-6 inline-block px-8 py-2.5 bg-orange-500 text-white rounded-full font-medium hover:bg-orange-600 transition">
                Selesai
            </a>
        </div>
    </div>

    {{-- >>> Popup Unduh CV Berhasil <<< --}}
    <div x-show="showPopupUnduh" x-transition 
         @click.self="showPopupUnduh = false"
         class="fixed inset-0 flex items-center justify-center bg-black bg-opacity-50 z-50">
        <div class="bg-white rounded-xl shadow-lg p-8 max-w-sm w-full text-center relative">
            <img src="{{ asset('icon/berhasil.png') }}" 
                 alt="Ilustrasi" class="w-32 mx-auto mb-4">
            <h2 class="text-lg font-semibold text-gray-800">
                CV Anda Berhasil Diunduh!
            </h2>
            <p class="text-sm text-gray-500 mt-1">
                CV yang diunduh akan otomatis tersimpan di perangkat anda
            </p>
           <a href="{{ route('profil.pelamar') }}" 
               class="mt-6 inline-block px-8 py-2.5 bg-orange-500 text-white rounded-full font-medium hover:bg-orange-600 transition">
                Selesai
            </a>
        </div>
    </div>

    {{-- >>> Konten Lain <<< --}}
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-16 px-10">
        <!-- Kolom Kiri - Data Diri -->
        <div class="space-y-6">
            <h2 class="text-lg font-semibold text-left border-b-2 border-orange-500 pb-1">Data Diri</h2>
    
            <!-- Nama Lengkap -->
            <div>
                <label class="block text-sm font-medium mb-1">Nama Lengkap <span class="text-red-500">*</span></label>
                <input type="text" class="w-full border rounded-lg px-3 py-2 focus:outline-none focus:border-orange-500">
            </div>
    
            <!-- Gender -->
            <div>
                <label class="block text-sm font-medium mb-1">Gender <span class="text-red-500">*</span></label>
                <div class="flex gap-6">
                    <label class="flex items-center gap-2 cursor-pointer">
                        <input type="radio" name="gender" class="text-orange-500 focus:ring-orange-500">
                        Laki - Laki
                    </label>
                    <label class="flex items-center gap-2 cursor-pointer">
                        <input type="radio" name="gender" class="text-orange-500 focus:ring-orange-500">
                        Perempuan
                    </label>
                </div>
            </div>
    
            <!-- Tanggal Lahir -->
            <div>
                <label class="block text-sm font-medium mb-1">Tanggal Lahir <span class="text-red-500">*</span></label>
                <input type="date" class="w-full border rounded-lg px-3 py-2 focus:outline-none focus:border-orange-500">
            </div>
    
            <!-- No. Tlp -->
            <div>
                <label class="block text-sm font-medium mb-1">No. Tlp</label>
                <input type="text" class="w-full border rounded-lg px-3 py-2 focus:outline-none focus:border-orange-500">
            </div>
    
            <!-- Deskripsi Diri -->
            <div>
                <label class="block text-sm font-medium mb-1">Deskripsi Diri <span class="text-red-500">*</span></label>
                <textarea class="w-full border rounded-lg px-3 py-2 focus:outline-none focus:border-orange-500" rows="3"></textarea>
            </div>
    
            <!-- Alamat -->
            <div>
                <label class="block text-sm font-medium mb-1">Alamat</label>
                <a href="{{route('profil.alamat')}}"
                   class="block w-full bg-orange-500 text-white rounded-lg px-3 py-2 text-center hover:bg-orange-600">
                   Alamat
                </a>
            </div>                
    
            <!-- Organisasi -->
            <button class="w-full flex justify-between items-center border border-orange-500 text-orange-500 rounded-lg px-3 py-2 hover:bg-orange-50">
                Tambahkan Organisasi
                <span class="text-xl font-bold">+</span>
            </button>
    
            <!-- Pengalaman Kerja -->
            <button class="w-full flex justify-between items-center border border-orange-500 text-orange-500 rounded-lg px-3 py-2 hover:bg-orange-50">
                Tambahkan Pengalaman Kerja
                <span class="text-xl font-bold">+</span>
            </button>
    
            <!-- Skill -->
            <button class="w-full flex justify-between items-center border border-orange-500 text-orange-500 rounded-lg px-3 py-2 hover:bg-orange-50">
                Tambahkan Skill
                <span class="text-xl font-bold">+</span>
            </button>

            <!-- Sosial Media -->
            <h2 class="text-lg font-semibold border-b-2 border-orange-500 pb-1">Sosial Media</h2>

            <!-- Instagram -->
            <div>
                <label class="block text-sm font-medium mb-1">Instagram</label>
                <input type="text" placeholder="Instagram"
                    class="w-full border rounded-lg px-3 py-2 focus:outline-none focus:border-orange-500">
            </div>

            <!-- LinkedIn -->
            <div>
                <label class="block text-sm font-medium mb-1">LinkedIn</label>
                <input type="text" placeholder="LinkedIn"
                    class="w-full border rounded-lg px-3 py-2 focus:outline-none focus:border-orange-500">
            </div>

            <!-- Website -->
            <div>
                <label class="block text-sm font-medium mb-1">Website</label>
                <input type="text" placeholder="Website"
                    class="w-full border rounded-lg px-3 py-2 focus:outline-none focus:border-orange-500">
            </div>

            <!-- Twitter -->
            <div>
                <label class="block text-sm font-medium mb-1">Twitter</label>
                <input type="text" placeholder="Twitter"
                    class="w-full border rounded-lg px-3 py-2 focus:outline-none focus:border-orange-500 mb-80">
            </div>
        </div>
    

        <!-- Kolom Kanan - Informasi Akun -->
        <div class="space-y-6">
            <h2 class="text-lg font-semibold text-left border-b-2 border-orange-500 pb-1">Informasi Akun</h2>
    
            <div>
                <label class="block text-sm font-medium">ID Pengguna</label>
                <input type="text" class="w-full border rounded-lg px-3 py-2 mt-1 focus:outline-none focus:border-orange-500">
            </div>
    
            <div>
                <label class="block text-sm font-medium">Nama Pengguna</label>
                <input type="text" class="w-full border rounded-lg px-3 py-2 mt-1 focus:outline-none focus:border-orange-500">
            </div>
    
            <div>
                <label class="block text-sm font-medium">Email</label>
                <input type="email" class="w-full border rounded-lg px-3 py-2 mt-1 focus:outline-none focus:border-orange-500">
            </div>
    
            <div>
                <label class="block text-sm font-medium">Kata Sandi</label>
                <input type="password" class="w-full border rounded-lg px-3 py-2 mt-1 focus:outline-none focus:border-orange-500">
            </div>
    
            <div class="mt-6">
                <h2 class="text-center text-lg font-semibold border-b-2 border-orange-500 pb-1 mb-3">Ekspektasi Gaji</h2>
                <div>
                    <div class="flex gap-3">
                        <input type="number" placeholder="Rp." class="w-1/2 border rounded-lg px-3 py-2 focus:outline-none focus:border-orange-500">
                        <input type="number" placeholder="Rp." class="w-1/2 border rounded-lg px-3 py-2 focus:outline-none focus:border-orange-500">
                    </div>
                </div>
            </div>

            <div class="mt-6 text-sm text-orange-500 space-y-3">
                <!-- Item 1 -->
                <div class="flex items-start gap-2">
                    <span class="w-5 h-5 flex items-center justify-center rounded-full bg-orange-500 mt-0.5 shrink-0">
                        <i data-feather="check" class="w-3 h-3 text-white"></i>
                    </span>
                    <p class="text-orange-500">Setelah menjadi kandidat Accepted, CV anda akan otomatis terkunci ke akses perusahaan</p>
                </div>
                
                <!-- Item 2 -->
                <div class="flex items-start gap-2">
                    <span class="w-5 h-5 flex items-center justify-center rounded-full bg-orange-500 mt-0.5">
                        <i data-feather="check" class="w-3 h-3 text-white"></i>
                    </span>
                    <p>Bagian profil akan tampil di profil akun pada website perusahaan</p>
                </div>
            </div>
        </div>
    </div> 
</div>
@endsection
