@extends('admin.layouts.app')
@section('content')
    <!-- Header -->
    @include('admin.layouts.header', ['title' => 'Data Talent Hunter'])

    <div class="p-4 mt-6 flex justify-between items-center flex-wrap gap-4 mb-6">
        <div class="flex space-x-2">
            <a href="{{ route('admin.dataperusahaan.perusahaan.index') }}"
                class="border border-gray-400  text-gray-700 px-4 py-2 rounded-lg font-medium hover:bg-gray-300 transition duration-300">Perusahaan</a>
            <a href="{{ route('admin.dataperusahaan.perusahaan.recruitment.index') }}"
                class="border border-gray-400  text-gray-700 px-4 py-2 rounded-lg font-medium hover:bg-gray-300 transition duration-300">Recruitment</a>
            <a href="{{ route('admin.dataperusahaan.perusahaan.talenthunter.index') }}"
                class="bg-gray-800 text-white px-4 py-2 rounded-lg font-medium shadow-md">Talent Hunter</a>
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

    <div class="mt-6 border border-gray-400 p-4 rounded-xl shadow-md overflow-x-auto">
        <table class="w-full table-auto text-left">
            <thead>
                <tr class="text-gray-500 uppercase text-sm leading-normal">
                    <th class="py-3 px-6">ID</th>
                    <th class="py-3 px-6">Nama Perusahaan</th>
                    <th class="py-3 px-6">Email</th>
                    <th class="py-3 px-6">Telepon</th>
                    <th class="py-3 px-6">Alamat</th>
                    <th class="py-3 px-6 text-center">Aksi</th>
                </tr>
            </thead>
            <tbody class="text-gray-600 text-sm font-semibold">
                @forelse ($talentHunters as $th)
                    <tr class="border-b border-gray-200 hover:bg-gray-100">
                        <td class="py-3 px-6 whitespace-nowrap">{{ $th->id }}</td>
                        <td class="py-3 px-6 whitespace-nowrap">{{ $th->perusahaan?->namaPerusahaan ?? '-' }}</td>
                        <td class="py-3 px-6 whitespace-nowrap">{{ $th->perusahaan?->email ?? '-' }}</td>
                        <td class="py-3 px-6 whitespace-nowrap">{{ $th->perusahaan?->teleponPerusahaan ?? '-' }}</td>
                        <td class="py-3 px-6 whitespace-nowrap">Jawa Tengah</td>
                        <td class="py-3 px-6 text-center">
                            <div class="flex justify-center gap-2">
                                <a href="{{ route('admin.dataperusahaan.perusahaan.talenthunter.show') }}"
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
            <div class="p-6">
                <form action="" method="">
                    @csrf
                    <!-- Header -->
                    <div class="flex justify-center items-center pb-3">
                        <h3 class="text-2xl font-semibold text-gray-900">Konfirmasi</h3>
                    </div>

                    <!-- Body -->
                    <div class="flex justify-center py-4">
                        <textarea name="alasan" id="alasan" class="border border-gray-400 rounded-lg p-1 w-full h-28"
                            placeholder="Masukan Alasan"></textarea>
                    </div>

                    <!-- Footer -->
                    <div class="flex justify-center gap-2 pt-3">
                        <button type="submit"
                            class=" bg-green-500 font-semibold text-white text-center px-6 py-2 rounded-xl">
                            Kirim
                        </button>
                    </div>
                </form>
            </div>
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
