<aside class="w-64 h-screen bg-orange-500 text-white fixed flex flex-col">
    <!-- Header -->
    <div class="p-4 flex items-center space-x-2">
        <img src="{{ asset('img/logo_aker_putih.png') }}" alt="Logo" class="h-10">
        <span class="font-bold text-2xl">areakerja.com</span>
    </div>

    <hr class="border-orange-400 mb-4">

    <!-- Scrollable Menu -->
    <nav class="flex-1 overflow-y-auto px-4 space-y-2">
        <span class="text-xs uppercase text-gray-200">Umum</span>
        <a href="{{ route('finance.dashboard') }}"
           class="flex items-center space-x-2 p-2 rounded-lg transition transform hover:scale-105 hover:shadow-lg 
           {{ request()->routeIs('finance.dashboard') ? 'border-l-4 border-orange-500 text-orange-500 bg-white font-semibold' : 'text-white' }}">
            <i data-feather="layout"></i>
            <span>Dashboard</span>
        </a>
    
        <span class="text-xs uppercase text-gray-200 mt-4">Finance</span>
        <a href="{{ route('finance.paketharga.index') }}"
           class="flex items-center space-x-2 p-2 rounded-lg transition transform hover:scale-105 hover:shadow-lg 
           {{ request()->routeIs('finance.paketharga.index') ? 'border-l-4 border-orange-500 text-orange-500 bg-white font-semibold' : 'text-white' }}">
            <i data-feather="package"></i>
            <span>Paket Harga</span>
        </a>
    
        <a href="{{ route('finance.omset.index') }}"
        class="flex items-center space-x-2 p-2 rounded-lg transition transform hover:scale-105 hover:shadow-lg 
        {{ request()->routeIs('finance.omset.index') ? 'border-l-4 border-orange-500 text-orange-500 bg-white font-semibold' : 'text-white' }}">
            <i data-feather="dollar-sign"></i>
            <span>Omset Perusahaan</span>
        </a>
    
        <!-- Dropdown Catatan -->
<div class="relative">
    <!-- Trigger -->
    <button id="toggleBtn" 
        class="flex items-center justify-between w-full p-2 rounded-lg transition transform hover:scale-105 hover:shadow-lg text-white">
        <div class="flex items-center space-x-2">
            <i data-feather="clipboard"></i>
            <span>Catatan Transaksi</span>
        </div>
        <i id="toggleArrow" 
           class="transition-transform duration-300 {{ Request::is('finance/note-trans/*') ? 'rotate-180' : '' }}" 
           data-feather="chevron-down"></i>
    </button>

    <!-- Submenu -->
    <div id="subMenu" 
         class="{{ Request::is('finance/note-trans/*') ? '' : 'hidden' }} pl-8 mt-2 space-y-1">
        <a href="{{ route('finance.note-trans.koin-tunai') }}"
           class="flex items-center space-x-2 p-2 rounded-lg transition transform hover:scale-105 hover:shadow-lg 
            {{ request()->routeIs('finance.note-trans.koin-tunai') ? 'border-l-4 border-orange-500 text-orange-500 bg-white font-semibold' : 'text-white' }}">
          <i data-feather="credit-card" class="w-4 h-4"></i>
           <span>Koin & Tunai</span>
        </a>
        <a href="{{ route('finance.note-trans.riwayat-koin') }}"
        class="flex items-center space-x-2 p-2 rounded-lg transition transform hover:scale-105 hover:shadow-lg 
        {{ request()->routeIs('finance.note-trans.riwayat-koin') ? 'border-l-4 border-orange-500 text-orange-500 bg-white font-semibold' : 'text-white' }}">
           <i data-feather="refresh-cw" class="w-4 h-4"></i>
           <span>Riwayat Koin</span>
        </a>
        <a href="{{ route('finance.note-trans.riwayat-tunai') }}"
        class="flex items-center space-x-2 p-2 rounded-lg transition transform hover:scale-105 hover:shadow-lg 
        {{ request()->routeIs('finance.note-trans.riwayat-tunai') ? 'border-l-4 border-orange-500 text-orange-500 bg-white font-semibold' : 'text-white' }}">
           <i data-feather="repeat" class="w-4 h-4"></i>
           <span>Riwayat Tunai</span>
        </a>
    </div>
</div>

<script>
document.addEventListener("DOMContentLoaded", function () {
    feather.replace();

    const btn = document.getElementById("toggleBtn");
    const menu = document.getElementById("subMenu");
    const arrow = document.getElementById("toggleArrow");

    btn.addEventListener("click", (e) => {
        e.preventDefault();
        menu.classList.toggle("hidden");
        arrow.classList.toggle("rotate-180");
    });
});
</script>

        
        <a href="{{ route('finance.laporan-trans.report') }}"
        class="flex items-center space-x-2 p-2 rounded-lg transition transform hover:scale-105 hover:shadow-lg 
        {{ request()->routeIs('finance.laporan-trans.*') 
        ? 'border-l-4 border-orange-500 text-orange-500 bg-white font-semibold' 
        : 'text-white' }}">
            <i data-feather="file-text"></i>
            <span>Laporan Transaksi</span>
        </a>
    </nav>

    <!-- Footer -->
    <!-- Tombol Keluar -->
<div class="px-4 py-2">
    <a 
        href="{{ route('finance.login') }}"
        @click.prevent="showLogout = true"
        class="flex items-center space-x-2 p-2 rounded-lg hover:bg-orange-600 w-full">
        <i data-feather="log-out"></i>
        <span>Keluar</span>
    </a>
</div>


<!-- Overlay Modal -->
<div x-data="{ showLogout: false }">
    <template x-if="showLogout">
        <div class="fixed inset-0 flex items-center justify-center bg-black bg-opacity-50 z-50">
            <div class="bg-white rounded-2xl p-8 text-center shadow-lg max-w-md w-full">
                <img src="{{ asset('img/logout_illustration.svg') }}" alt="Logout" class="w-24 mx-auto mb-4">

                <h2 class="text-xl font-bold mb-2">Konfirmasi Keluar</h2>
                <p class="text-gray-600 mb-6">
                    Apakah anda yakin untuk keluar dari <span class="font-semibold">Jason Statham</span>?
                </p>

                <div class="flex justify-center gap-4">
                    <a href="{{ route('finance.login') }}"
                       class="bg-orange-500 hover:bg-orange-600 text-white px-6 py-2 rounded-lg">
                        Keluar
                    </a>
                    <button @click="showLogout = false"
                            class="bg-gray-300 hover:bg-gray-400 px-6 py-2 rounded-lg">
                        Batal
                    </button>
                </div>
            </div>
        </div>
    </template>
</div>

</aside>
