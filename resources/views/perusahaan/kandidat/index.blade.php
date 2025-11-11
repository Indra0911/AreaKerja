@extends('perusahaan.layouts.app')

@section('content')
<div class="font-sans w-full m-0 p-0">

    <!-- Hero Section -->
    <section class="relative w-full h-64 md:h-80 flex items-center justify-start text-white">
        <img src="/img/bg_dafdat.jpg" alt="Background" class="absolute inset-0 w-full h-full object-cover">
        <div class="absolute inset-0 bg-black bg-opacity-50"></div>
        <div class="relative z-10 px-6 md:px-16">
            <h1 class="text-3xl md:text-4xl font-bold">Kandidat Area Kerja</h1>
            <p class="mt-2 text-lg">Rekrut karyawan terakreditasi di Area Kerja</p>
        </div>
    </section>

    <!-- Filter + Coin -->
    <section class="bg-white w-full py-4 px-6 md:px-12 flex justify-between items-center relative -mt-6 z-20">
        <div class="w-full flex justify-between items-center">
            <!-- Filter -->
            <div class="flex items-center bg-white shadow-lg rounded-lg px-4 py-2 text-center transition-all duration-300 hover:shadow-xl">
                <div class="flex items-center border-r pr-3 mr-3">
                    <i class="fa-solid fa-head-side-virus"></i>
                    <select class="outline-none bg-transparent text-gray-700">
                        <option>Skill</option>
                        <option>Videografer</option>
                        <option>UI/UX</option>
                        <option>Programming</option>
                    </select>
                </div>
                <div class="flex items-center border-r pr-3 mr-3">
                    <i class="fa-solid fa-calendar"></i>
                    <select class="outline-none bg-transparent text-gray-700">
                        <option>Umur</option>
                        <option>15-20</option>
                        <option>20-25</option>
                        <option>25-30</option>
                    </select>
                </div>
                <div class="flex items-center pr-3 mr-3">
                    <i class="fa-solid fa-venus-mars"></i>
                    <select class="outline-none bg-transparent text-gray-700">
                        <option>Gender</option>
                        <option>Laki-laki</option>
                        <option>Perempuan</option>
                    </select>
                </div>

                <!-- Tombol Cari -->
                <button
                    class="bg-orange-500 text-white px-5 py-2 rounded-lg shadow-md hover:shadow-xl hover:-translate-y-1 active:scale-95 transition-all duration-300 ease-out">
                    Cari Kandidat
                </button>
            </div>

            <!-- Coin -->
            <div class="bg-white shadow-md rounded-lg px-4 py-2 flex items-center gap-2 ml-4 hover:shadow-xl transition-all duration-300">
                <img src="{{ asset('icon/koin-4.png') }}" class="w-12 h-12 text-yellow-500"></img>
                <div>
                    <p class="font-bold text-xl text-gray-800">80</p>
                    <a href="{{ route ('perusahaan.Koin.index') }}"
                        class="text-green-600 text-sm font-medium flex items-center gap-1 hover:underline">
                        Top Up Koin <span class="text-lg">+</span>
                    </a>
                </div>
            </div>
        </div>
    </section>

    <!-- Table Kandidat -->
    <section class="bg-white w-full py-8 px-4 md:px-12">
        <div class="overflow-x-auto shadow-lg rounded-lg hover:shadow-xl transition-all duration-300">
            <table class="w-full border-collapse">
                <thead class="bg-orange-600 text-left text-white">
                    <tr>
                        <th class="p-3">Nama</th>
                        <th class="p-3">Skill</th>
                        <th class="p-3">Umur</th>
                        <th class="p-3">Pengalaman</th>
                        <th class="p-3">Gender</th>
                        <th class="p-3 text-center">CV</th>
                        <th class="p-3 text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody class="text-gray-700">
                    @for ($i = 0; $i < 10; $i++)
                        <tr class="border-b hover:bg-orange-50 transition-all duration-200">
                            <td class="p-3">Bambang Kumis</td>
                            <td class="p-3">UI/UX</td>
                            <td class="p-3">27 Tahun</td>
                            <td class="p-3">Expert</td>
                            <td class="p-3">Laki-laki</td>
                            <td class="p-3 text-center">
                                <!-- CV Trigger -->
                                <button
                                    class="openCvModal text-orange-600 hover:text-orange-800 hover:-translate-y-0.5 transition-all duration-200">
                                    <i class="fa-solid fa-file-arrow-down text-xl"></i>
                                </button>
                            </td>
                            <td class="p-3 text-center">
                                <!-- Tombol Beli -->
                                <button
                                    class="bg-orange-500 text-white px-4 py-1 rounded-md shadow-md hover:bg-orange-600 hover:shadow-lg hover:-translate-y-1 active:scale-95 transition-all duration-300 openBuyModal">
                                    Beli
                                </button>
                            </td>
                        </tr>
                    @endfor
                </tbody>
            </table>
        </div>
    </section>

    <!-- Popup CV Modal -->
    <div id="cvModal" class="fixed inset-0 bg-black bg-opacity-60 flex items-center justify-center hidden z-50 transition-opacity duration-300">
        <div class="bg-white w-11/12 md:w-3/4 lg:w-1/2 rounded-lg shadow-xl relative overflow-y-auto max-h-[90vh] transform transition-all scale-100 hover:scale-105 duration-300">
            <button id="closeCvModal" class="absolute top-3 right-3 text-gray-600 hover:text-black text-xl">
                <i class="fa-solid fa-xmark"></i>
            </button>
            <img src="/img/CV.png" alt="CV Kandidat" class="w-full rounded-t-lg">
        </div>
    </div>

    <!-- Popup Beli Modal -->
    <div id="buyModal" class="fixed inset-0 bg-black bg-opacity-60 flex items-center justify-center hidden z-50 transition-opacity duration-300">
        <div class="bg-white w-96 rounded-xl shadow-xl p-6 text-center relative transform transition-all hover:scale-105 duration-300">
            <!-- Harga -->
            <div class="text-3xl font-bold text-yellow-500 flex items-center justify-center">
                100<img src="{{ asset('icon/koin-2.png') }}" class="w-10 h-10 inline-block">
            </div>
            <p class="mt-4 text-gray-700">Beli kandidat area kerja</p>

            <!-- Tombol -->
            <div class="flex justify-center gap-4 mt-6">
                <button
                    class="bg-green-500 text-white px-6 py-2 rounded-lg shadow-md hover:bg-green-600 hover:shadow-lg hover:-translate-y-1 active:scale-95 transition-all duration-300">
                    Beli
                </button>
                <button id="closeBuyModal"
                    class="bg-red-500 text-white px-6 py-2 rounded-lg shadow-md hover:bg-red-600 hover:shadow-lg hover:-translate-y-1 active:scale-95 transition-all duration-300">
                    Batal
                </button>
            </div>
        </div>
    </div>

</div>

<!-- Script Modal -->
<script>
    document.addEventListener("DOMContentLoaded", () => {
        // CV Modal
        const cvModal = document.getElementById("cvModal");
        const openCvBtns = document.querySelectorAll(".openCvModal");
        const closeCvBtn = document.getElementById("closeCvModal");

        openCvBtns.forEach(btn => btn.addEventListener("click", () => cvModal.classList.remove("hidden")));
        closeCvBtn.addEventListener("click", () => cvModal.classList.add("hidden"));
        cvModal.addEventListener("click", e => {
            if (e.target === cvModal) cvModal.classList.add("hidden");
        });

        // Buy Modal
        const buyModal = document.getElementById("buyModal");
        const openBuyBtns = document.querySelectorAll(".openBuyModal");
        const closeBuyBtn = document.getElementById("closeBuyModal");

        openBuyBtns.forEach(btn => btn.addEventListener("click", () => buyModal.classList.remove("hidden")));
        closeBuyBtn.addEventListener("click", () => buyModal.classList.add("hidden"));
        buyModal.addEventListener("click", e => {
            if (e.target === buyModal) buyModal.classList.add("hidden");
        });
    });
</script>
@endsection
