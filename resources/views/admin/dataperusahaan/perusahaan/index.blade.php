@extends('admin.layouts.app')
@section('content')
    @include('admin.layouts.header', ['title' => 'Data Perusahaan'])

    <div class="p-4 flex mt-6 justify-between items-center flex-wrap gap-4 mb-6">
        <div class="flex space-x-2">
            <a href="{{ route('admin.dataperusahaan.perusahaan.index') }}"
                class="bg-gray-800 text-white px-4 py-2 rounded-lg font-medium shadow-md">Perusahaan</a>
            <a href="{{ route('admin.dataperusahaan.perusahaan.recruitment.index') }}"
                class="border border-gray-400 text-gray-700 px-4 py-2 rounded-lg font-medium hover:bg-gray-300 transition duration-300">Recruitment</a>
            <a href="{{ route('admin.dataperusahaan.perusahaan.talenthunter.index') }}"
                class="border border-gray-400  text-gray-700 px-4 py-2 rounded-lg font-medium hover:bg-gray-300 transition duration-300">Talent
                Hunter</a>
        </div>
        <div class="flex items-center space-x-2 w-full sm:w-auto">
            <div class="relative flex-grow">
                <input type="text" placeholder="nama/username..."
                    class="w-full pl-3 pr-10 py-2 border rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 transition duration-300">
                <svg xmlns="http://www.w3.org/2000/svg"
                    class="absolute right-3 top-1/2 -translate-y-1/2 h-5 w-5 text-gray-400" fill="none"
                    viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                </svg>
            </div>
            <button
                class="bg-gray-600 text-white px-4 py-2 rounded-lg font-medium hover:bg-blue-700 transition duration-300">Cari</button>
        </div>
    </div>


    <!-- Daftar Perusahaan -->
    <div class="mt-6 border border-gray-400 p-4 rounded-xl shadow-md overflow-x-auto">
        <table class="w-full table-auto text-left">
            <thead>
                <tr class="text-gray-500 uppercase text-sm leading-normal">
                    <th class="py-3 px-6">ID</th>
                    <th class="py-3 px-6">Nama Perusahaan</th>
                    <th class="py-3 px-6">Email</th>
                    <th class="py-3 px-6">Telepon</th>
                    <th class="py-3 px-6">Alamat</th>
                    <th class="py-3 px-6">Status Akun</th>
                    <th class="py-3 px-6 text-center">Aksi</th>
                </tr>
            </thead>
            <tbody class="text-gray-600 text-sm font-semibold">
                @forelse ($perusahaans as $perusahaan)
                    <tr class="border-b hover:bg-gray-50 transition">
                        <td class="px-6 py-3">{{ $perusahaan->user->id }}</td>
                        <td class="px-6 py-3">{{ $perusahaan->namaPerusahaan }}</td>
                        <td class="px-6 py-3">{{ $perusahaan->user->email ?? '-' }}</td>
                        <td class="px-6 py-3">{{ $perusahaan->teleponPerusahaan ?? '-' }}</td>
                        <td class="px-6 py-3">
                            @if ($perusahaan->alamats->count())
                                {{ $perusahaan->alamats->first()->kota ?? '-' }},
                                {{ $perusahaan->alamats->first()->provinsi ?? '-' }}
                            @else
                                -
                            @endif
                        </td>
                        <td class="px-6 py-3">
                            @if ($perusahaan->user->status == 'aktif')
                                <span class="px-2 py-1 text-xs rounded-full bg-green-100 text-green-800">Aktif</span>
                            @else
                                <span class="px-2 py-1 text-xs rounded-full bg-red-100 text-red-800">Nonaktif</span>
                            @endif
                        </td>
                        <td class="py-3 px-6 text-center">
                            <div class="flex justify-center gap-2">
                                <a href="{{ route('admin.dataperusahaan.perusahaan.detail', $perusahaan->id) }}"
                                    class="bg-gray-700 px-2 py-1 transition duration-300">
                                    <i data-feather="eye" class="text-white h-5 w-5"></i>
                                </a>
                                <button type="button" class="bg-gray-700 px-2 py-1 transition duration-300"
                                    data-id="{{ $perusahaan->user->id }}" onclick="KonfirBekukan(this)">
                                    <i data-feather="slash" class="text-white h-5 w-5"></i>
                                </button>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="px-6 py-8 text-center text-gray-500">
                            Tidak ada data perusahaan
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <!-- Modal Konfirmasi Bekukan -->
    <div id="konfirbekukan"
        class="fixed inset-0 z-50 hidden bg-black/50 justify-center items-center transition-opacity duration-300 opacity-0">
        <div id="modalbox"
            class="bg-white rounded-2xl shadow-lg w-full max-w-md p-6 transform transition-all duration-300 scale-95 translate-y-4">

            <div class="p-6 text-center">
                <img src="{{ asset('icon/danger.png') }}" alt="Peringatan" class="w-20 h-20 mx-auto mb-4">
                <p class="text-gray-600 mb-6">Yakin ingin membekukan akun perusahaan ini?</p>

                <div class="flex justify-center gap-6">
                    <button id="btnYaBekukan" class="px-8 py-2 bg-green-500 text-white rounded-xl">Ya</button>
                    <button onclick="BatalBekukan()" class="px-8 py-2 bg-red-500 text-white rounded-xl">Batal</button>
                </div>
            </div>
        </div>
    </div>

    <!-- Modal Alasan Dibekukan -->
    <div id="alasan"
        class="fixed inset-0 z-50 hidden bg-black/50 justify-center items-center transition-opacity duration-300 opacity-0">
        <div id="modalContent"
            class="bg-white rounded-2xl shadow-lg w-full max-w-md p-6 transform transition-all duration-300 scale-95 translate-y-4">

            <form id="formBekukan" method="POST">
                @csrf
                <div class="text-center">
                    <h3 class="text-2xl font-semibold text-gray-900 mb-4">Masukkan Alasan Pembekuan</h3>
                    <textarea name="alasan_freeze_akun" class="border border-gray-400 rounded-lg p-2 w-full h-28 resize-none"
                        placeholder="Masukan alasan pembekuan akun..." required></textarea>

                    <div class="flex justify-center gap-4 pt-5">
                        <button type="submit" class="bg-green-500 text-white px-6 py-2 rounded-xl">Kirim</button>
                    </div>
                </div>
            </form>
        </div>
    </div>

    <script>
        let selectedId = null;

        // Modal konfirmasi pertama
        function KonfirBekukan(button) {
            selectedId = button.getAttribute('data-id'); // simpan ID sementara
            const modal = document.getElementById("konfirbekukan");
            const modalContent = document.getElementById("modalbox");

            modal.classList.remove("hidden");
            modal.classList.add("flex");

            setTimeout(() => {
                modal.classList.remove("opacity-0");
                modalContent.classList.remove("scale-95", "translate-y-4");
            }, 10);

            // Set event "Ya" dinamis
            document.getElementById('btnYaBekukan').onclick = function() {
                BatalBekukan(); // tutup modal konfirmasi
                Alasan(); // buka modal alasan
            };
        }

        function BatalBekukan() {
            const modal = document.getElementById("konfirbekukan");
            const modalContent = document.getElementById("modalbox");

            modal.classList.add("opacity-0");
            modalContent.classList.add("scale-95", "translate-y-4");

            setTimeout(() => {
                modal.classList.remove("flex");
                modal.classList.add("hidden");
            }, 300);
        }

        // Modal alasan
        function Alasan() {
            const modal = document.getElementById("alasan");
            const modalContent = document.getElementById("modalContent");
            const form = document.getElementById("formBekukan");

            // ubah action sesuai ID yang dipilih
            form.action = `/admin/dataperusahaan/perusahaan/${selectedId}/bekukan`;

            modal.classList.remove("hidden");
            modal.classList.add("flex");

            setTimeout(() => {
                modal.classList.remove("opacity-0");
                modalContent.classList.remove("scale-95", "translate-y-4");
            }, 10);
        }

        function tutupAlasan() {
            const modal = document.getElementById("alasan");
            const modalContent = document.getElementById("modalContent");

            modal.classList.add("opacity-0");
            modalContent.classList.add("scale-95", "translate-y-4");

            setTimeout(() => {
                modal.classList.remove("flex");
                modal.classList.add("hidden");
            }, 300);
        }
    </script>
@endsection
