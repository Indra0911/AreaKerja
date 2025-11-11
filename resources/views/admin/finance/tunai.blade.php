@extends('admin.layouts.app')
@section('content')
    <!-- Header -->
    @include('admin.layouts.header', ['title' => 'Data Transaksi Tunai'])

    <div class="p-4 mt-6 flex justify-between items-center flex-wrap gap-4 mb-6">
        <div class="flex space-x-2">
            <a href="{{ route('admin.finance.koin') }}"
                class="border border-gray-400 text-gray-700 px-4 py-2 rounded-lg font-medium hover:bg-gray-300 transition duration-300">Koin</a>
            <a href="{{ route('admin.finance.tunai') }}"
                class="bg-gray-800 text-white px-4 py-2 rounded-lg font-medium shadow-md">Tunai</a>
        </div>
        <div class="flex items-center space-x-2 w-full sm:w-auto">
            <div class="flex border border-gray-400 rounded-lg overflow-hidden w-80">
                <!-- Dropdown -->
                <select class="px-3 py-2 border-r border-gray-400 text-sm text-gray-600 focus:outline-none">
                    <option>No. Ref</option>
                    <option>Status</option>
                </select>

                <!-- Input -->
                <input type="text" placeholder="991773493631" class="flex-1 px-3 py-2 text-sm focus:outline-none" />
            </div>
            <button
                class="bg-black text-white px-4 py-2 rounded-lg font-medium hover:bg-blue-700 transition duration-300">Cari</button>
        </div>
    </div>

    <!-- Table -->
    <div class="border border-gray-400 p-4 rounded-xl shadow overflow-hidden">
        <table class="w-full text-sm text-left border-collapse">
            <thead class="font-bold">
                <tr>
                    <th class="px-6 py-3">No</th>
                    <th class="px-6 py-3">No.Referensi</th>
                    <th class="px-6 py-3">Jenis</th>
                    <th class="px-6 py-3">Dari</th>
                    <th class="px-6 py-3">Sumber Dana</th>
                    <th class="px-6 py-3">Transaksi Koin</th>
                    <th class="px-6 py-3">Status</th>
                    <th class="px-6 py-3 text-center">Aksi</th>
                </tr>
            </thead>
            <tbody class="font-semibold">
                @foreach (range(1, 10) as $i)
                    <tr class="border-b">
                        <td class="px-6 py-3">{{ $i }}</td>
                        <td class="px-6 py-3">991773439631</td>
                        <td class="px-6 py-3">Open CV</td>
                        <td class="px-6 py-3">AppleCorp.</td>
                        <td class="px-6 py-3">VA BCA</td>
                        <td class="px-6 py-3">1.000 Koin</td>
                        <td class="px-6 py-3">
                            @if ($i % 2 == 0)
                                <span class="text-green-600 font-semibold">Success</span>
                            @else
                                <span class="text-red-500 font-semibold">Pending</span>
                            @endif
                        </td>
                        <td class="px-6 py-3 text-center">
                            <button onclick="openModal()" class=" p-2 text-blue-500">
                                <i class="fa-solid fa-file-circle-check text-[20px]""></i>
                            </button>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>

    <!-- Modal Transaksi-->
    <div id="buktiTransaksi"
        class="fixed inset-0 z-50 hidden bg-black/50 justify-center items-center transition-opacity duration-300 opacity-0">
        <div id="modalContent"
            class="bg-white rounded-2xl shadow-lg w-full max-w-md p-6 transform transition-all duration-300 scale-95 translate-y-4">

            <div class="relative text-center">
                <!-- Header -->
                <div class="flex justify-end items-center">
                    <button onclick="closeModal()" class="text-gray-400 hover:text-gray-600 text-xl">
                        ✕
                    </button>
                </div>

                <h2 class="text-xl font-bold">Top Up Berhasil</h2>

                <!-- Icon -->
                <div class="flex justify-center mt-4">
                    <div class="flex items-center justify-center rounded-full bg-orange-100">
                        <img src="{{ asset('icon/cheklist.png') }}" alt="Berhasil" class="w-20 h-20">
                    </div>
                </div>

                <!-- Detail transaksi -->
                <div class="my-4">

                    <div class="flex justify-between p-2">
                        <div class="font-semibold">
                            <span>No.Transaksi</span>
                        </div>
                        <div>
                            <span>081798973683</span>
                        </div>
                    </div>

                    <div class="flex justify-between p-2">
                        <div class="font-semibold">
                            <span>Status</span>
                        </div>
                        <div>
                            <span class="bg-orange-500 text-white px-4 py-2 text-sm rounded-xl text-center">
                                Berhasil
                            </span>
                        </div>
                    </div>

                    <div class="flex justify-between p-2">
                        <div class="font-semibold">
                            <span>Jenis Transaksi</span>
                        </div>
                        <div>
                            <span>Open CV</span>
                        </div>
                    </div>

                    <div class="flex justify-between p-2">
                        <div class="font-semibold">
                            <span>Nama Pengirim</span>
                        </div>
                        <div>
                            <span>Seven inc</span>
                        </div>
                    </div>

                    <div class="flex justify-between p-2">
                        <div class="font-semibold">
                            <span>Nama Penerima</span>
                        </div>
                        <div>
                            <span>Area Kerja</span>
                        </div>
                    </div>

                    <div class="flex justify-between p-2">
                        <div class="font-semibold">
                            <span>Metode Pembayaran</span>
                        </div>
                        <div>
                            <span>BCA</span>
                        </div>
                    </div>

                    <div class="flex justify-between p-2">
                        <div class="font-semibold">
                            <span>Tgl/Waktu</span>
                        </div>
                        <div>
                            <span>25 juni 12:30 WIB</span>
                        </div>
                    </div>

                    <div class="flex justify-between p-2">
                        <div class="font-semibold">
                            <span>Nominal</span>
                        </div>
                        <div>
                            <span>Rp. 1.000.000</span>
                        </div>
                    </div>

                    <div class="flex justify-between p-2">
                        <div class="font-semibold">
                            <span>Biaya Admin</span>
                        </div>
                        <div>
                            <span>Rp. 2.500</span>
                        </div>
                    </div>

                    <div>
                        <span>-----------------------------------------------------------</span>
                    </div>

                    <div class="flex justify-between p-2 ">
                        <div class="font-semibold">
                            <span>Total Pembayaran</span>
                        </div>
                        <div>
                            <span>Rp. 1.002.500</span>
                        </div>
                    </div>

                </div>

                <!-- Footer -->
                <div>
                    <div class="flex justify-center">
                        <img src="{{ asset('img/logo_aker.png') }}" alt="areakerja.com" class="w-20 h-20">
                    </div>
                    <div>
                        <span>Copyright@2024areakerja.com</span>
                    </div>
                </div>

            </div>
        </div>

        <script>
            function openModal() {
                const modal = document.getElementById("buktiTransaksi");
                const modalContent = document.getElementById("modalContent");

                modal.classList.remove("hidden");
                modal.classList.add("flex");

                setTimeout(() => {
                    modal.classList.remove("opacity-0");
                    modalContent.classList.remove("scale-95", "translate-y-4");
                }, 10);
            }

            function closeModal() {
                const modal = document.getElementById("buktiTransaksi");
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
