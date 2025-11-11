@extends('admin.layouts.app')

@section('content')
    <!-- Header -->
    @include('admin.layouts.header', ['title' => 'Data Kandidat'])

    <div class="p-4 rounded-lg flex mt-6 justify-between items-center flex-wrap gap-4">
        <div class="flex space-x-2">
            <a href="{{ route('admin.pelamar.kandidat.index') }}"
                class="bg-gray-600 text-white px-4 py-2 rounded-lg font-medium shadow-md">Kandidat</a>
            <a href="{{ route('admin.pelamar.nonkandidat') }}"
                class="border border-gray-400 text-gray-700 px-4 py-2 rounded-lg font-medium hover:bg-gray-300 transition duration-300">Non
                Kandidat</a>
            <a href="{{ route('admin.pelamar.calonkandidat') }}"
                class="border border-gray-400 text-gray-700 px-4 py-2 rounded-lg font-medium hover:bg-gray-300 transition duration-300">Calon
                Kandidat</a>
        </div>

        <!-- Search -->
        <form action="{{ route('admin.pelamar.kandidat.index') }}" method="GET" class="flex gap-2">
            <div class="flex items-center space-x-2 sm:w-auto">
                <div class="relative flex-grow">
                    <input type="text" name="q" value="{{ request('q') }}" placeholder="nama/username..."
                        class="w-full pl-3 pr-10 py-2 border rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 transition duration-300">
                    <svg xmlns="http://www.w3.org/2000/svg"
                        class="absolute right-3 top-1/2 -translate-y-1/2 h-5 w-5 text-gray-400" fill="none"
                        viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                    </svg>
                </div>
                <button type="submit"
                    class="bg-gray-600 text-white px-4 py-2 rounded-lg font-medium transition duration-300">
                    Cari
                </button>
            </div>
        </form>
    </div>

    <div class="mt-6 p-4 border border-gray-400 rounded-xl shadow-md overflow-x-auto">
        <table class="w-full table-auto text-left">
            <thead>
                <tr class="text-gray-500 uppercase text-sm leading-normal">
                    <th class="py-3 px-6">ID</th>
                    <th class="py-3 px-6">Nama</th>
                    <th class="py-3 px-6">Skill</th>
                    <th class="py-3 px-6">Pendidikan</th>
                    <th class="py-3 px-6">Alamat</th>
                    <th class="py-3 px-6">Status Akun</th>
                    <th class="py-3 px-6 text-center">Aksi</th>
                </tr>
            </thead>
            <tbody class="text-gray-600 text-sm font-semibold">
                @forelse ($kandidats as $kandidat)
                    <tr class="border-b border-gray-200 hover:bg-gray-100">
                        <td class="py-3 px-6 whitespace-nowrap">{{ $kandidat->user->id }}</td>
                        <td class="py-3 px-6 whitespace-nowrap">{{ $kandidat->nama_pelamar }}</td>
                        <td class="py-3 px-6 whitespace-nowrap">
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
                        <td class="py-3 px-6 whitespace-nowrap">
                            @if ($kandidat->riwayatPendidikan->count() > 0)
                                {{ $kandidat->riwayatPendidikan->last()->pendidikan ?? '-' }}
                            @else
                                -
                            @endif
                        </td>
                        <td class="py-3 px-6 whitespace-nowrap">
                            @if ($kandidat->alamatPelamar->count() > 0)
                                {{ $kandidat->alamatPelamar->first()->provinsi ?? '-' }}
                            @else
                                -
                            @endif
                        </td>
                        <td class="py-3 px-6 whitespace-nowrap">
                            @if ($kandidat->user->status == 'aktif')
                                <span class="px-2 py-1 text-xs rounded-full bg-green-100 text-green-800">Aktif</span>
                            @else
                                <span class="px-2 py-1 text-xs rounded-full bg-red-100 text-red-800">Nonaktif</span>
                            @endif
                        </td>
                        <td class="py-3 px-6 text-center">
                            <div class="flex justify-center gap-2">
                                <a href="{{ route('admin.pelamar.kandidat.show', $kandidat->id) }}"
                                    class="bg-gray-700 px-2 py-1 transition duration-300">
                                    <i data-feather="eye" class="text-white h-5 w-5"></i>
                                </a>
                                <button onclick="KonfirBekukan()" class="bg-gray-700 px-2 py-1 transition duration-300">
                                    <i data-feather="slash" class="text-white h-5 w-5"></i>
                                </button>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="px-6 py-3 text-gray-500">
                            Belum ada kandidat.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <!-- Modal Konfirmasi Bekukan-->
    <div id="konfirbekukan"
        class="fixed inset-0 z-50 hidden bg-black/50 justify-center items-center transition-opacity duration-300 opacity-0">
        <div id="modalbox"
            class="bg-white rounded-2xl shadow-lg w-full max-w-md p-6 transform transition-all duration-300 scale-95 translate-y-4">

            <div class="p-6">
                <!-- Header -->
                <div class="flex justify-center items-center pb-3">
                    <img src="{{ asset('icon/danger.png') }}" alt="Peringatan" class="w-20 h-20">
                </div>

                <!-- Body -->
                <div class="flex justify-center items-center py-4">
                    <p class="text-gray-600">Yakin akn membekukan</p>
                </div>

                <!-- Footer -->
                <div class="flex justify-center gap-6 pt-3">
                    <button onclick="Alasan()" class="px-8 py-2 bg-green-500 text-white rounded-xl">
                        Ya
                    </button>
                    <button onclick="BatalBekukan()" class="px-8 py-2 bg-red-500 rounded-xl text-white">
                        Batal
                    </button>
                </div>
            </div>
        </div>
    </div>

    <script>
        function KonfirBekukan() {
            const modal = document.getElementById("konfirbekukan");
            const modalContent = document.getElementById("modalbox");

            modal.classList.remove("hidden");
            modal.classList.add("flex");

            setTimeout(() => {
                modal.classList.remove("opacity-0");
                modalContent.classList.remove("scale-95", "translate-y-4");
            }, 10);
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
    </script>

    <!-- Modal Alasan Di Bekukan-->
    <div id="alasan"
        class="fixed inset-0 z-50 hidden bg-black/50 justify-center items-center transition-opacity duration-300 opacity-0">
        <div id="modalContent"
            class="bg-white rounded-2xl shadow-lg w-full max-w-md p-6 transform transition-all duration-300 scale-95 translate-y-4">
            <form action="{{ route('admin.pelamar.kandidat.bekukan', $kandidat->user->id) }}" method="post">
                @csrf
                <div class="text-center">
                    <h3 class="text-2xl font-semibold text-gray-900 mb-4">Masukkan Alasan Pembekuan</h3>
                    <textarea name="alasan_freeze_akun" class="border border-gray-400 rounded-lg p-2 w-full h-28 resize-none"
                        placeholder="Masukan alasan pembekuan akun..." required></textarea>

                    <!-- Footer -->
                    <div class="flex justify-center gap-4 pt-5">
                        <button type="submit" class="bg-green-500 text-white px-6 py-2 rounded-xl">Kirim</button>
                    </div>
                </div>
            </form>
        </div>
    </div>

    <script>
        function Alasan() {

            BatalBekukan();

            const modal = document.getElementById("alasan");
            const modalContent = document.getElementById("modalContent");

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
