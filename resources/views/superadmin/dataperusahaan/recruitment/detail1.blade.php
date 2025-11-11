@extends('superadmin.layouts.app')

@section('content')
    <!-- Header -->
    @include('superadmin.layouts.header', ['title' => 'Detail Pelamar'])

    <div class="p-6 mt-6 flex justify-center">
        <div class="w-full max-w-3xl bg-white rounded-xl shadow-lg p-8 relative">
            <!-- Header -->
            <div class="flex justify-between items-start mb-6">
                <div class="flex items-start space-x-4">
                    <img src="https://via.placeholder.com/100" alt="Foto Profil"
                        class="w-15 h-20 rounded-full object-cover border">
                    <div>
                        <h2 class="text-lg font-bold text-gray-900">Bambang Kurnia</h2>
                        <p class="text-sm text-gray-700">
                            Saya adalah lulusan Teknik Informatika di Universitas Gadjah Mada yang memiliki
                            minat besar dalam pengembangan web dan aplikasi.
                        </p> lore
                    </div>
                </div>
                <button class="text-gray-500 hover:text-gray-700 text-xl">&times;</button>
            </div>

            <!-- Informasi Utama -->
            <div class="grid grid-cols-2 gap-8 text-sm mb-6">
                <div class="space-y-2">
                    <p><span class="font-bold">User ID</span> <br> 743158000</p>
                    <p><span class="font-bold">Nama Lengkap</span> <br> Bambang Kurnia</p>
                    <p><span class="font-bold">Alamat</span> <br> JL RE Mardanito RT19 No.80</p>
                    <p><span class="font-bold">No.Telepon</span> <br> 0895363530921</p>
                </div>
                <div class="space-y-2">
                    <p><span class="font-bold">Username</span> <br> bambangkurnia</p>
                    <p><span class="font-bold">Email</span> <br> bambangkurnia@gmail.com</p>
                    <p><span class="font-bold">Gender</span> <br> Laki-laki</p>
                    <p><span class="font-bold">Keahlian</span> <br> Front-End Developer</p>
                </div>
            </div>

            <!-- Social Media -->
            <h3 class="font-semibold text-gray-800 mb-2">Social Media</h3>
            <div class="grid grid-cols-1 text-sm mb-7">
                <p class="mb-2"><span class="font-bold">Instagram</span> : bambang_kurnia</p>
                <p class="mb-2"><span class="font-bold">LinkedIn</span> : bambang-kurnia</p>
                <p class="mb-2"><span class="font-bold">Website</span> : www.bambangkurnia.com</p>
                <p class="mb-2"><span class="font-bold">Twitter</span> : bambang_kurnia</p>
            </div>


            <!-- Organisasi -->
            <h3 class="font-bold text-gray-800 mb-2">Organisasi</h3>
            <ol class="list-decimal list-inside text-sm mb-6 space-y-1">
                <li>Nama Organisasi | Jabatan | 20xx-20xx</li>
                <li>Nama Organisasi | Jabatan | 20xx-20xx</li>
            </ol>

            <!-- Pengalaman Kerja -->
            <h3 class="font-semibold text-gray-800 mb-2">Pengalaman Kerja</h3>
            <ol class="list-decimal list-inside text-sm mb-6 space-y-1">
                <li>Nama Pekerjaan | Nama Perusahaan | Lokasi | 20xx-20xx</li>
                <li>Nama Pekerjaan | Nama Perusahaan | Lokasi | 20xx-20xx</li>
            </ol>

            <!-- Riwayat Pendidikan -->
            <h3 class="font-semibold text-gray-800 mb-2">Riwayat Pendidikan</h3>
            <ol class="list-decimal list-inside text-sm mb-6 space-y-1">
                <li>SMA N 11 Yogyakarta | Teknik Komputer dan Jaringan | 20xx-20xx</li>
                <li>Universitas Amikom Yogyakarta | Informatika | 20xx-20xx</li>
            </ol>

            <!-- Tombol -->
            <div class="flex flex-col items-center space-y-4 mt-8 w-full">
                <a href="{{ route('sa.dtcompeny.perusahaan.recruitment.edit') }}"
                    class="w-full max-w-md bg-blue-500 hover:bg-blue-600 text-white py-3 rounded-md text-sm text-center">
                    Edit
                </a>
                <a href="#"
                    class="w-full max-w-md bg-green-500 hover:bg-green-600 text-white py-3 rounded-md text-sm text-center">
                    Unduh
                </a>
                <button onclick="document.getElementById('confirmModal').classList.remove('hidden')"
                    class="w-full max-w-md bg-red-500 hover:bg-red-600 text-white py-3 rounded-md text-sm">
                    Hapus
                </button>
            </div>

        </div>
    </div>

    <!-- Modal Konfirmasi Hapus -->
    <div id="confirmModal" class="hidden fixed inset-0 bg-black/50 flex justify-center items-center z-50">
        <div class="bg-white rounded-xl shadow-lg p-6 w-full max-w-md">
            <h3 class="text-lg font-semibold mb-4">Konfirmasi Hapus</h3>
            <p class="text-sm text-gray-600 mb-6">Apakah Anda yakin ingin menghapus Data Recruitment ini?</p>
            <div class="flex justify-end space-x-3">
                <button onclick="document.getElementById('confirmModal').classList.add('hidden')"
                    class="bg-gray-200 hover:bg-gray-300 px-4 py-2 rounded-md">Batal</button>
                <button onclick="showSuccess()"
                    class="bg-red-500 hover:bg-red-600 text-white px-4 py-2 rounded-md">Hapus</button>
            </div>
        </div>
    </div>

    <!-- Popup Sukses -->
    <div id="successPopup"
        class="hidden fixed bottom-6 right-6 bg-white border border-gray-300 rounded-lg shadow-lg flex items-center p-4 z-50">
        <div class="bg-green-500 text-white rounded-full w-6 h-6 flex items-center justify-center mr-3">✔</div>
        <span class="text-gray-800 font-semibold">Data Recruitment Berhasil Dihapus</span>
    </div>

    <script>
        function showSuccess() {
            document.getElementById('confirmModal').classList.add('hidden');
            let popup = document.getElementById('successPopup');
            popup.classList.remove('hidden');
            setTimeout(() => popup.classList.add('hidden'), 3000);
        }
    </script>
@endsection
