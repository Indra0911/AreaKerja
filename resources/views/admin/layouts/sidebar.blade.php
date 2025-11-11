<aside class="w-64 min-h-screen bg-gray-700 text-white flex flex-col">
    <!-- Logo -->
    <div class="px-6 py-4 flex items-center m gap-2">
        <img src="{{ asset('img/logo_aker_putih.png') }}" alt="Logo" class="w-8 h-8">
        <span class="font-semibold text-sm">areakerja.com</span>
    </div>

    <hr class="w-40 mx-auto ml-5 border-t border-whie mb-5 ">

    <!-- Lokasi -->
    <div x-data="{ open: false }" class="relative px-6 mb-4">
        <!-- Button -->
        <button @click="open = !open"
            class="w-full bg-white text-gray-800 text-sm font-medium px-3 py-2 rounded-lg shadow flex justify-between items-center">
            Yogyakarta
            <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 ml-2" viewBox="0 0 20 20" fill="currentColor">
                <path fill-rule="evenodd"
                    d="M5.23 7.21a.75.75
                 0   011.06.02L10 11.18l3.71-3.95a.75.75 0 111.08 1.04l-4.25 4.5a.75.75 0 01-1.08 0l-4.25-4.5a.75.75 0 01.02-1.06z"
                    clip-rule="evenodd" />
            </svg>
        </button>

        <!-- Dropdown -->
        <div x-show="open" @click.outside="open = false"
            class="absolute right-0 mt-2 px-4 py-2 bg-white rounded-xl shadow-lg flex flex-col z-50">
            <a href="#"
                class="w-full px-3 py-2 text-black hover:bg-gray-100 hover:scale-105 hover:shadow-lg transition transform font-semibold text-center">
                Bandung
            </a>
            <a href="#"
                class="w-full px-3 py-2 text-black hover:bg-gray-100 hover:scale-105 hover:shadow-lg transition transform font-semibold text-center">
                Sleman
            </a>
            <a href="#"
                class="w-full px-3 py-2 text-black hover:bg-gray-100 hover:scale-105 hover:shadow-lg transition transform font-semibold text-center">
                Wates
            </a>
        </div>
    </div>



    <!-- Menu Umum -->
    <nav class="mb-6 px-3 space-y-1">
        <p class="px-3 text-xs uppercase tracking-wide text-gray-300 mb-2">Umum</p>
        <a href="{{ route('admin.dashboard') }}"
            class="flex items-center space-x-2 p-2 rounded-lg transition transform hover:scale-105 hover:shadow-lg 
           {{ request()->routeIs('admin.dashboard') ? 'border-l-4 border-black-500 text-black bg-white font-semibold' : 'text-white' }}">
            <i data-feather="grid" class="w-5 h-5"></i>
            <span>Dashboard</span>
        </a>
    </nav>

    <!-- Menu Finance -->
    <nav class="px-3 mt-1 space-y-1">
        <p class="px-3 text-xs uppercase tracking-wide text-gray-300 mb-2">Finance</p>
        <a href="{{ route('admin.profile.index') }}"
            class="flex items-center space-x-2 p-2 rounded-lg transition transform hover:scale-105 hover:shadow-lg
            {{ request()->routeIs('admin.profile.') ? 'border-l-4 border-black-500 text-black bg-white font-semibold' : 'text-white' }}">
            <i data-feather="user" class="w-5 h-5"></i>
            <span>Profile</span>
        </a> 

        <a href="{{ route('admin.pelamar.kandidat.index') }}"
            class="flex items-center space-x-2 p-2 rounded-lg transition transform hover:scale-105 hover:shadow-lg
            {{ request()->routeIs('admin.pelamar.*') ? 'border-l-4 border-black-500 text-black bg-white font-semibold' : 'text-white' }}">
            <i data-feather="file-text" class="w-5 h-5"></i>
            <span>Pelamar</span>
        </a>

        <a href="{{ route('admin.dataperusahaan.perusahaan.index') }}"
            class="flex items-center space-x-2 p-2 rounded-lg transition transform hover:scale-105 hover:shadow-lg
            {{ request()->routeIs('admin.dataperusahaan.*') ? 'border-l-4 border-black-500 text-black bg-white font-semibold' : 'text-white' }}">
            <i data-feather="briefcase" class="w-5 h-5"></i>
            <span>Perusahaan</span>
        </a>

        <a href="{{ route('admin.finance.koin') }}"
            class="flex items-center space-x-2 p-2 rounded-lg transition transform hover:scale-105 hover:shadow-lg
            {{ request()->routeIs('admin.finance.*') ? 'border-l-4 border-black-500 text-black bg-white font-semibold' : 'text-white' }}">
            <i data-feather="credit-card" class="w-5 h-5"></i>
            <span>Finance</span>
        </a>

        <a href="{{ route('admin.tipskerja.index') }}"
            class="flex items-center space-x-2 p-2 rounded-lg transition transform hover:scale-105 hover:shadow-lg
            {{ request()->routeIs('admin.tipskerja.*') ? 'border-l-4 border-black-500 text-black bg-white font-semibold' : 'text-white' }}">
            <i data-feather="book-open" class="w-5 h-5"></i>
            <span>Tips Kerja</span>
        </a>

        <a href="{{ route('admin.event.index') }}"
            class="flex items-center space-x-2 p-2 rounded-lg transition transform hover:scale-105 hover:shadow-lg
            {{ request()->routeIs('admin.event.*') ? 'border-l-4 border-black-500 text-black bg-white font-semibold' : 'text-white' }}">
            <i data-feather="calendar" class="w-5 h-5"></i>
            <span>Event</span>
        </a>

    </nav>

    <!-- Logout -->
    <div class="mt-auto px-3 py-4">
        <button type="submit" onclick="openModal()"
            class="flex items-center space-x-2 p-2 rounded-lg transition transform hover:scale-105 hover:shadow-lg w-full text-left text-white">
            <i data-feather="log-out" class="w-5 h-5"></i>
            <span>Keluar</span>
        </button>
    </div>

    <!-- Modal Konfirmasi keluar -->
    <div id="konfirkeluar"
        class="fixed inset-0 z-50 hidden bg-black/50 justify-center items-center transition-opacity duration-300 opacity-0">
        <div id="modalContent"
            class="bg-white rounded-2xl shadow-lg w-full  max-w-md p-10 transform transition-all duration-300 scale-95 translate-y-4">

            <div class="p-6">
                <!-- Header -->
                <div class="flex justify-center font-bold pb-3">
                    <h3 class="text-2xl font-semibold text-gray-900">Konfirmasi Keluar</h3>
                </div>
                
                <!-- Body -->
                <div class="flex justify-center font-semibold py-4">
                    <p class="text-1xl text-gray-600">Apakah anda yakin ingin keluar</p>
                </div>
            </div>
                
            <!-- Footer -->
            <div class="flex justify-center gap-6 pt-3">
                <form action="{{ route('admin.logout') }}" method="POST">
                    @csrf
                    <button class="px-4 py-2 bg-green-500 text-white rounded-xl">
                        Keluar
                    </button>
                </form>
                <button onclick="closeModal()" class="px-4 py-2 bg-red-500 rounded-xl">
                    Batal
                </button>
            </div>
        </div>
    </div>

    <script>
        function openModal() {
            const modal = document.getElementById("konfirkeluar");
            const modalContent = document.getElementById("modalContent");

            modal.classList.remove("hidden");
            modal.classList.add("flex");

            setTimeout(() => {
                modal.classList.remove("opacity-0");
                modalContent.classList.remove("scale-95", "translate-y-4");
            }, 10);
        }

        function closeModal() {
            const modal = document.getElementById("konfirkeluar");
            const modalContent = document.getElementById("modalContent");

            modal.classList.add("opacity-0");
            modalContent.classList.add("scale-95", "translate-y-4");

            setTimeout(() => {
                modal.classList.remove("flex");
                modal.classList.add("hidden");
            }, 300);
        }
    </script>
</aside>
