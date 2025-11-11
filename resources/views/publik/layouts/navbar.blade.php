<nav class="bg-white shadow-md border-b border-gray-100">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex justify-between h-16 items-center">

            <!-- Logo -->
            <div class="flex items-center space-x-2">
                <img src="{{ asset('img/logo_aker.png') }}" alt="Logo" class="h-12 w-auto">
                <span class="text-orange-500 font-bold text-xl">areakerja.com</span>
            </div>

            <!-- Menu -->
            <div class="hidden md:flex space-x-6 font-medium">
                <a href="{{ route('publik.home') }}"
                   class="{{ request()->routeIs('publik.home') ? 'text-orange-700 font-semibold' : 'text-orange-500' }} hover:scale-110 transition">
                    Beranda
                </a>
                <a href="{{ route('publik.hunter.index') }}"
                   class="{{ request()->routeIs('publik.hunter.index') ? 'text-orange-700 font-semibold' : 'text-orange-500' }} hover:scale-110 transition">
                    Talent Hunter
                </a>
                <a href="{{ route('publik.tips.tipsKerja') }}"
                   class="{{ request()->routeIs('publik.tips.*') ? 'text-orange-700 font-semibold' : 'text-orange-500' }} hover:scale-110 transition">
                    Tips Kerja
                </a>
                <a href="{{ route('publik.kandidat.index') }}"
                   class="{{ request()->routeIs('publik.kandidat.index') ? 'text-orange-700 font-semibold' : 'text-orange-500' }} hover:scale-110 transition">
                    Daftar Kandidat
                </a>
                <a href="{{ route('publik.pasang-lamaran.index') }}"
                   class="{{ request()->routeIs('publik.pasang-lamaran.*') ? 'text-orange-700 font-semibold' : 'text-orange-500' }} hover:scale-110 transition">
                    Pasang Lowongan
                </a>
            </div>

            <!-- Bagian kanan navbar -->
            <div class="flex items-center space-x-4 relative">

                <!-- Jika belum login -->
                @guest
                <a href="{{ route('publik.login') }}"
                   class="bg-orange-500 hover:bg-orange-600 text-white font-semibold px-4 py-2 rounded-lg">
                   Masuk
                </a>
                @endguest

                <!-- Jika sudah login -->
                @auth
                <div class="relative" x-data="{ open: false, openLogout: false }">

                    <!-- Tombol dropdown -->
                    <button @click="open = !open" class="flex items-center space-x-2 focus:outline-none">
                        <img src="{{ Auth::user()->profile_photo_url ?? asset('img/99.jpg') }}"
                             class="w-9 h-9 rounded-full border">
                    </button>

                    <!-- Dropdown -->
                    <div x-show="open" @click.away="open = false" x-transition
                         class="absolute right-0 mt-3 w-64 bg-white rounded-xl shadow-lg border overflow-hidden z-50">

                        <!-- Header Profil -->
                        <div class="flex items-center gap-3 p-4 border-b">
                            <img src="{{ Auth::user()->profile_photo_url ?? asset('img/99.jpg') }}"
                                 class="w-12 h-12 rounded-full border">
                            <div>
                                <h4 class="font-semibold">{{ Auth::user()->username }}</h4>
                                <p class="text-sm text-gray-500">{{ Auth::user()->email }}</p>
                                <p class="text-xs text-orange-500 font-medium">
                                    {{ ucfirst(Auth::user()->role) }}
                                </p>
                            </div>
                        </div>

                        <!-- Menu List -->
                        <ul class="p-2 space-y-1">
                            <li>
                                <a href="{{ route('profil.pelamar') }}"
                                   class="group flex items-center gap-3 px-3 py-2 rounded-lg hover:bg-gray-100">
                                    <i data-feather="user" class="w-4 h-4 text-gray-500 group-hover:text-orange-500"></i>
                                    <span class="text-gray-700 group-hover:text-orange-500">Profil</span>
                                </a>
                            </li>
                            <li>
                                <a href="{{route("publik.savelowongan.tersimpan")}}"
                                   class="group flex items-center gap-3 px-3 py-2 rounded-lg hover:bg-gray-100">
                                    <i data-feather="bookmark" class="w-4 h-4 text-gray-500 group-hover:text-orange-500"></i>
                                    <span class="text-gray-700 group-hover:text-orange-500">Lowongan Tersimpan</span>
                                </a>
                            </li>
                            <li>
                                <a href="{{ route('profil.transprofil') }}"
                                   class="group flex items-center gap-3 px-3 py-2 rounded-lg hover:bg-gray-100">
                                    <i data-feather="credit-card" class="w-4 h-4 text-gray-500 group-hover:text-orange-500"></i>
                                    <span class="text-gray-700 group-hover:text-orange-500">Transaksi</span>
                                </a>
                            </li>
                            <li>
                                <a href="{{ route('publik.bantuan-FAQ.index') }}"
                                   class="group flex items-center gap-3 px-3 py-2 rounded-lg hover:bg-gray-100">
                                    <i data-feather="help-circle" class="w-4 h-4 text-gray-500 group-hover:text-orange-500"></i>
                                    <span class="text-gray-700 group-hover:text-orange-500">Bantuan</span>
                                </a>
                            </li>
                        </ul>

                        <!-- Tombol Keluar -->
                        <div class="p-3 border-t">
                            <button @click="openLogout = true"
                                    class="w-full bg-orange-500 hover:bg-orange-600 text-white font-semibold py-2 rounded-lg">
                                Keluar
                            </button>
                        </div>
                    </div>

                    <!-- Popup Konfirmasi Logout -->
                    <div x-show="openLogout" class="fixed inset-0 flex items-center justify-center z-50" x-transition>
                        <div class="absolute inset-0 bg-black bg-opacity-50" @click="openLogout = false"></div>
                        <div class="relative bg-white rounded-2xl shadow-xl p-6 w-96 text-center z-10" x-transition.scale>
                            <img src="{{ asset('icon/berhasil.png') }}" alt="Success" class="w-28 mx-auto mb-4">
                            <h2 class="text-lg font-semibold text-gray-800 mb-2">Konfirmasi Keluar</h2>
                            <p class="text-sm text-gray-600 mb-6">
                                Apakah kamu yakin ingin keluar dari
                                <span class="font-semibold text-gray-800">{{ Auth::user()->username }}</span>?
                            </p>
                            <div class="flex justify-center gap-3">
                                <form method="POST" action="{{ route('publik.logout') }}">
                                    @csrf
                                    <button type="submit"
                                            class="bg-orange-500 hover:bg-orange-600 text-white px-4 py-2 rounded-lg font-medium">
                                        Ya, Keluar
                                    </button>
                                </form>
                                <button @click="openLogout = false"
                                        class="bg-gray-200 hover:bg-gray-300 text-gray-700 px-4 py-2 rounded-lg font-medium">
                                    Batal
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
                @endauth
            </div>
        </div>
    </div>
</nav>

<!-- AlpineJS & Feather Icons -->
<script src="https://unpkg.com/alpinejs" defer></script>
<script src="https://unpkg.com/feather-icons"></script>
<script>feather.replace();</script>
